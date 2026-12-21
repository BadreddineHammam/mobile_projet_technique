<?php
require_once __DIR__ . "/../model/domain.php" ;
require_once __DIR__ . "/service_check.php" ;
class service       extends check
{
  public ?domaine $variable = NULL ;

  public function __construct(?domaine $variable_1 = NULL)
  {
    $this->variable = $variable_1 ;
  }

  public function connexion_to_domaine() :domaine
  {
    if($this->variable === NULL)
    {
        $this->variable = new domaine() ;
    }
    return $this->variable ;
  }

  public function fetch_service() :array
  {
        return $this->connexion_to_domaine()->model_fetch_data() ;
  }

  public function receive_service(array $input) :array
  {
    $name_service = trim($input['nom'] ?? "") ;
    $description_service = trim($input['description'] ?? "") ;

    if(empty($name_service) || empty($description_service) )
    {
      throw new InvalidArgumentException("the name or the description are empty");
    }
    $this->check($name_service);
    $this->connexion_to_domaine()->model_recieve_data($name_service ,$description_service);

    return [
    'message' => 'the data has been injected successfully' ,
    'success' => true
    ];
  }

  
}

?>