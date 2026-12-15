<?php

declare(strict_types=1);

namespace Com\Daw2\Models;

use Com\Daw2\Core\BaseDbModel;

class ProveedoresModel extends BaseDbModel
{
    private const FROM = "FROM proveedor pr LEFT JOIN aux_countries ac ON ac.id = pr.id_country LEFT JOIN producto p ON pr.cif = p.proveedor";
    private const FROM_COUNT = "FROM proveedor pr";
    private const GROUP_BY = " GROUP BY pr.cif";
    private const SELECT = "SELECT pr.*, ac.country_name, COUNT(p.id_producto) as num_productos ";
    private const SELECT_COUNT = "SELECT COUNT(*) ";

    private const ORDER_BY = ['pr.cif', 'pr.codigo', 'pr.nombre', 'pr.email', 'pr.telefono', 'ac.country_name'];
    private const DEFAULT_ORDER = 1;
    private const int PAGE_SIZE = 20;

    /**
     * @param array $filtros Array con los filtros
     * @param bool $limit si true (default), se limita el resultado al valor page.size de .env, si false no se limita el resultado (útil para mostrar los select con todo el contenido)
     * @return array Proveedores que cumplen los requisitos. Limitado en caso de que $limit sea true
     */
    public function getBy(array $filtros = ['order' => 3], bool $limit = true): array
    {
        $sql = self::SELECT . self::FROM;
        $whereData = $this->getWhere($filtros);
        if ($whereData['condiciones'] !== []) {
            $sql .= " WHERE " . implode(" AND ", $whereData['condiciones']);
        }
        $sql .= self::GROUP_BY;
        if ($whereData['condicionesHaving'] !== []) {
            $sql .= " HAVING " . implode(" AND ", $whereData['condicionesHaving']);
        }
        $intOrder = $this->getOrderInt($filtros);
        $sql .= ' ORDER BY ' . self::ORDER_BY[abs($intOrder) - 1] . ($intOrder < 0 ? ' DESC' : ' ASC');
        if ($limit) {
            $currentPage = $this->getCurrentPage($filtros);
            $sql .= ' LIMIT ' . ($currentPage - 1) * self::PAGE_SIZE . ', ' . self::PAGE_SIZE . ' ';
        }
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($whereData['params']);
        return $stmt->fetchAll();
    }

    private function countBy(array $filters = []): int
    {
        $sql = self::SELECT_COUNT . self::FROM_COUNT;
        $whereData = $this->getWhere($filters);
        if ($whereData['condiciones'] !== []) {
            $sql .= " WHERE " . implode(" AND ", $whereData['condiciones']);
        }
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($whereData['params']);
        return (int)$stmt->fetchColumn();
    }

    private function getWhere(array $filtros = []): array
    {
        $condiciones = [];
        $params = [];
        $condicionesHaving = [];
        if (!empty($filtros['cif'])) {
            $condiciones[] = "pr.cif = :cif";
            $params["cif"] = $filtros['cif'];
        }
        if (!empty($filtros['codigo'])) {
            $condiciones[] = "pr.codigo = :codigo";
            $params["codigo"] = $filtros['codigo'];
        }
        if (!empty($filtros['nombre'])) {
            $condiciones[] = "pr.nombre LIKE :nombre";
            $params["nombre"] = "%" . $filtros['nombre'] . "%";
        }
        if (!empty($filtros['email'])) {
            $condiciones[] = "pr.email LIKE :email";
            $params["email"] = "%" . $filtros['email'] . "%";
        }
        if (!empty($filtros['pais'])) {
            $condiciones[] = "pr.id_country = :pais";
            $params["pais"] = $filtros['pais'];
        }
        if (!empty($filtros['num_productos_min']) && filter_var($filtros['num_productos_min'], FILTER_VALIDATE_INT) !== false) {
            $condicionesHaving[] = "pr.num_productos >= :num_productos_min";
            $params["num_productos_min"] = $filtros['num_productos_min'];
        }
        if (!empty($filtros['num_productos_max']) && filter_var($filtros['num_productos_max'], FILTER_VALIDATE_INT) !== false) {
            $condicionesHaving[] = "pr.num_productos <= :num_productos_max";
            $params["num_productos_max"] = $filtros['num_productos_max'];
        }
        return [
            "condiciones" => $condiciones,
            "params" => $params,
            "condicionesHaving" => $condicionesHaving
        ];
    }

    public function getOrderInt(array $filtros): int
    {
        if (empty($filtros['order']) || filter_var($filtros['order'], FILTER_VALIDATE_INT) === false) {
            return self::DEFAULT_ORDER;
        } else {
            if (abs((int)$filtros['order']) <= 0 || abs((int)$filtros['order']) > count(self::ORDER_BY)) {
                return self::DEFAULT_ORDER;
            } else {
                return (int)$filtros['order'];
            }
        }
    }

    public function getCurrentPage(array $filtros): int
    {
        if (empty($filtros['page']) || filter_var($filtros['page'], FILTER_VALIDATE_INT) === false) {
            return 1;
        } else {
            if ((int)$filtros['page'] < 1) {
                return 1;
            } else {
                return (int)$filtros['page'];
            }
        }
    }

    public function countPagesBy(array $filtros = []): int
    {
        return (int)ceil($this->countBy($filtros) / self::PAGE_SIZE);
    }

    public function delete(string $cif): bool
    {
        $this->pdo->beginTransaction();
        $stmt = $this->pdo->prepare('DELETE FROM proveedor WHERE cif=?');
        $stmt->execute([$cif]);
        if ($stmt->rowCount() == 1) {
            $stmtLog = $this->pdo->prepare('INSERT INTO log (operacion,tabla,detalle) VALUES (?,?,?)');
            $stmtLog->execute([
                'delete', 'proveedor', 'Borrado el proveedor con cif=' . $cif . '.'
            ]);
            $this->pdo->commit();
            return true;
        } else {
            $this->pdo->rollBack();
            return false;
        }
    }

    public function add(array $data): bool
    {
        try {
            $this->pdo->beginTransaction();
            $stmt = $this->pdo->prepare(
                'INSERT INTO proveedor(cif,codigo,nombre,direccion,website,id_country,email,telefono)
                        values (:cif,:codigo,:nombre,:direccion,:website,:id_country,:email,:telefono)'
            );
            $insertData = [
                'cif' => $data['cif'],
                'codigo' => $data['codigo'],
                'nombre' => $data['nombre'],
                'direccion' => $data['direccion'],
                'website' => $data['website'],
                'id_country' => $data['id_country'],
                'email' => $data['email'],
                'telefono' => $data['telefono']
            ];
            $stmt->execute($insertData);
            if ($stmt->rowCount() == 1) {
                $stmtLog = $this->pdo->prepare('INSERT INTO log (operacion,tabla,detalle) VALUES (?,?,?)');
                $detalle = 'Añadido un nuevo elemento a la tabla de proveedores con los datos: ' .
                    http_build_query($insertData, '', ',');
                if (
                    $stmtLog->execute([
                        'insert', 'proveedor', $detalle
                    ])
                ) {
                    $this->pdo->commit();
                    return true;
                } else {
                    $this->pdo->rollBack();
                    return false;
                }
            } else {
                $this->pdo->rollBack();
                return false;
            }
        } catch (\Exception $e) {
            $this->pdo->rollback();
            throw $e;
        }
    }

    public function find(string $cif): array|false
    {
        $stmt = $this->pdo->prepare('SELECT * FROM proveedor WHERE cif = ?');
        $stmt->execute([$cif]);
        return $stmt->fetch();
    }

    public function findByCodigo(string $codigo): array|false
    {
        $stmt = $this->pdo->prepare('SELECT * FROM proveedor WHERE codigo = ?');
        $stmt->execute([$codigo]);
        return $stmt->fetch();
    }

    public function edit(string $cif, array $data): bool
    {
        $this->pdo->beginTransaction();
        $stmt = $this->pdo->prepare(
            'UPDATE proveedor SET codigo = :codigo, nombre = :nombre, direccion = :direccion, website = :website, id_country = :id_country, email = :email, telefono = :telefono, cif = :cif WHERE cif = :oldCif'
        );
        $updateData = [
            'cif' => $data['cif'],
            'codigo' => $data['codigo'],
            'nombre' => $data['nombre'],
            'direccion' => $data['direccion'],
            'website' => $data['website'],
            'id_country' => $data['id_country'],
            'email' => $data['email'],
            'telefono' => $data['telefono'],
            'oldCif' => $cif
        ];
        $stmt->execute($updateData);
        $stmtLog = $this->pdo->prepare('INSERT INTO log (operacion,tabla,detalle) VALUES (?,?,?)');
        $detalle = 'Modificado el proveedor con cif: ' . $cif . '. Datos: ' . http_build_query($updateData, '', ',');
        if ($stmtLog->execute(['update', 'proveedor', $detalle])) {
            $this->pdo->commit();
            return true;
        } else {
            return false;
        }
    }
}
