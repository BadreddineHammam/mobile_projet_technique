<?php 
require_once __DIR__ . "/../config/database.php" ;

class domaine
{
    private ?PDO $domaine_connexion = NULL ;

    public function __construct(?PDO $variable = NULL)
    {
        $this->domaine_connexion = $variable ;
    }

    public function get_db() :PDO
    {
        if($this->domaine_connexion === NULL)
        {
            $this->domaine_connexion = database::get_connexion() ;
        }
        return $this->domaine_connexion ;
    }

    public function model_fetch_data() :array
    {
        $variable_model_fetch_data = $this->get_db()->query(
            "SELECT id, name_table AS nom, description_table AS description FROM table_project_1 ORDER BY id ASC"
        )->fetchAll();
        return $variable_model_fetch_data ;
    }

    public function model_recieve_data(string $name ,string $description) :bool
    {
        $variable_model_receive_data = $this->get_db()->prepare("INSERT INTO table_project_1 (name_table , description_table) VALUES (?,?) ")
        ->execute([$name,$description]);
        return $variable_model_receive_data ; //true or false
    }

    public function is_name_existe(string $name) :bool
    {
        $variable_is_name_existe = $this->get_db()->prepare("SELECT 1 FROM table_project_1 WHERE LOWER(TRIM(name_table)) = LOWER(?) LIMIT 1");
        $variable_is_name_existe->execute([$name]);

        return $variable_is_name_existe->fetchColumn() !== false ;
    }
}


?>