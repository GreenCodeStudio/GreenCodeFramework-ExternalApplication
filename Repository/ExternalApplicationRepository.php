<?php

namespace ExternalApplication\Repository;

use Core\Database\DB;
use Exception;


class ExternalApplicationRepository extends \Core\Repository
{

    public function __construct()
    {
        $this->archiveMode = static::ArchiveMode_OnlyExisting;
    }

    public function defaultTable(): string
    {
        return 'external_application';
    }

    public function getById($id)
    {
        $item = DB::get("SELECT ea.*, (SELECT json_arrayagg(json_object('id', eat.id, 'token', eat.token)) FROM external_application_token eat WHERE eat.id_external_application = ea.id) as tokens FROM external_application ea WHERE ea.id = ?", [$id])[0] ?? null;
        if ($item != null) {
            $item->tokens = json_decode($item->tokens ?? '[]');
            $item->permission = $this->getPermissions($item->id);
        }
        return $item;
    }

    public function getPermissions(int $applicationId)
    {
        $data = DB::getArray("SELECT * FROM external_application_permission eap WHERE id_external_application = ?", [$applicationId]);
        $ret = [];
        foreach ($data as $row) {
            $ret[$row['group']][$row['name']] = true;
        }
        return $ret;
    }

    public function getDataTable($options)
    {
        $start = (int)$options->start;
        $limit = (int)$options->limit;
        $sqlOrder = $this->getOrderSQL($options);
        $idUser = \Authorization\Authorization::getUserId();
        $rows = DB::get("SELECT *, (SELECT token FROM external_application_token eat WHERE eat.id_external_application = ea.id LIMIT 1) as token FROM external_application ea WHERE id_user = ? $sqlOrder LIMIT $start,$limit", [$idUser]);
        $total = DB::get("SELECT count(*) as count FROM external_application WHERE id_user = ?", [$idUser])[0]->count;
        return ['rows' => $rows, 'total' => $total];
    }

    private function getOrderSQL($options)
    {
        if (empty($options->sort))
            return "";
        else {
            $mapping = ['name' => 'name'];
            if (empty($mapping[$options->sort->col]))
                throw new Exception();
            return ' ORDER BY '.DB::safeKey($mapping[$options->sort->col]).' '.($options->sort->desc ? 'DESC' : 'ASC').' ';
        }
    }

    public function getUserId(int $id)
    {
        return DB::get("SELECT id_user FROM external_application WHERE id = ?", [$id])->id_user;
    }

    public function getByToken(string $token)
    {
        $item = DB::get("SELECT ea.*
FROM external_application ea
    JOIN  external_application_token eat ON eat.id_external_application = ea.id
    WHERE token = ?", [$token])[0] ?? null;

        if (!empty($item)) {
            $item->permissions = [];
            $permissionsArray = DB::getArray("SELECT * FROM external_application_permission eap WHERE eap.id_external_application = ?", [$item->id]);
            foreach ($permissionsArray as $row) {
                $item->permissions[$row['group']][$row['name']] = true;
            }
        }
        return $item;
    }

    public function insertToken($data)
    {
        DB::insert('external_application_token', $data);
    }

    public function updatePermissions(int $id, array $permissions)
    {
        DB::beginTransaction();
        DB::query("DELETE FROM external_application_permission WHERE id_external_application = ?", [$id]);
        foreach ($permissions as &$x) {
            $x['id_external_application'] = $id;
        }
        DB::insertMultiple('external_application_permission', $permissions);
        DB::commit();
    }
}
