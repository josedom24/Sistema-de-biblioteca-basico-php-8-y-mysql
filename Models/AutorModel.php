<?php
/**
 * Clase AutorModel
 *
 * Clase que contiene los metodos para gestionar los autores de la aplicación.
 *
 * @author Alberto Méndez
 * @date   2025-02-10
 */
class AutorModel extends Query
{
    public function __construct()
    {
        parent::__construct();
    }
    
     /**
     * Obtiene la respuesta con todos los autores
     *
     * @return Array
     */
    public function getAutor()
    {
        $sql = "SELECT * FROM autor";
        $res = $this->selectAll($sql);
        return $res;
    }
    
    /**
     * Inserta a un autor con su imagen
     *
     * @param string $autor Autor a insertar
     * @param string $img Imagen del autor a insertar
     * @return string Devuelve una respuesta
     */
    public function insertarAutor($autor, $img)
    {
        $verificar = "SELECT * FROM autor WHERE autor = '$autor'";
        $existe = $this->select($verificar);
        if (empty($existe)) {
            $query = "INSERT INTO autor(autor, imagen) VALUES (?, ?)";
            $datos = array($autor, $img);
            $data = $this->save($query, $datos);
            if ($data == 1) {
                $res = "ok";
            } else {
                $res = "error";
            }
        } else {
            $res = "existe";
        }
        return $res;
    }
    
    /**
     * Edita a un autor en base a su ID
     *
     * @param int $id Identificador del autor
     * @return string Devuelve una respuesta
     */
    public function editAutor($id)
    {
        $sql = "SELECT * FROM autor WHERE id = $id";
        $res = $this->select($sql);
        return $res;
    }
    
    /**
     * Actualiza el autor y la imagen en base a un id
     *
     * @param string $autor Identificador del autor
     * @param int $id Identificador del autor
     * @param string $img Imagen del autor
     * @return string Devuelve una respuesta
     */
    public function actualizarAutor($autor, $img, $id)
    {
        $query = "UPDATE autor SET autor = ?, imagen = ? WHERE id = ?";
        $datos = array($autor, $img ,$id);
        $data = $this->save($query, $datos);
        if ($data == 1) {
            $res = "modificado";
        } else {
            $res = "error";
        }
        return $res;
    }
    
     /**
     * Actualiza el estado de un autor
     *
     * @param string $estado Estado del autor
     * @param int $id Identificador del autor
     * @return string Devuelve una respuesta
     */
    public function estadoAutor($estado, $id)
    {
        $query = "UPDATE autor SET estado = ? WHERE id = ?";
        $datos = array($estado, $id);
        $data = $this->save($query, $datos);
        return $data;
    }
    
    /**
     * Verifica los permisos de un usuario
     *
     * @param int $id_user Identificador del usuario
     * @param string $permiso Permiso del usuario
     * @return boolean Devuelve si tiene permisos o no
     */
    public function verificarPermisos($id_user, $permiso)
    {
        $tiene = false;
        $sql = "SELECT p.*, d.* FROM permisos p INNER JOIN detalle_permisos d ON p.id = d.id_permiso WHERE d.id_usuario = $id_user AND p.nombre = '$permiso'";
        $existe = $this->select($sql);
        if ($existe != null || $existe != "") {
            $tiene = true;
        }
        return $tiene;
    }
    
     /**
     * Busca un autor
     *
     * @param int $valor Identifica el valor
     * @return string Devuelve un autor si lo hay
     */
    public function buscarAutor($valor)
    {
        $sql = "SELECT id, autor AS text FROM autor WHERE autor LIKE '%" . $valor . "%'  AND estado = 1 LIMIT 10";
        $data = $this->selectAll($sql);
        return $data;
    }
}
