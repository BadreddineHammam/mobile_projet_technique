<?php
header("Content-Type: application/json");
require_once __DIR__ . "/../service/service.php" ;

class controller
{
    private ?service $variable = NULL ;
    public function __construct(?service $variable_1 = NULL)
    {
        $this->variable = $variable_1 ;
    } 

    public function connexion_service()
    {
        if($this->variable === NULL)
        {
            $this->variable = new service() ;
        }
        return $this->variable ;
    }

    public function handel_request(string $path , string $method):void 
    {
        $path = rtrim($path, '/') ?: '/domaines';

        if($path !== '/domaines' && $path !== '/domaine')
        {
            http_response_code(404);
            echo json_encode(["message" => "invalid api" , "status" => false]);
            return ;
        }

        try
        {
            if(strtoupper($method) === 'GET')
            {
                $this->fetch_controller() ;
                return ;
            }
            if(strtoupper($method) === 'POST')
            {
                $this->receive_controller() ;
                return ;
            }
            http_response_code(405);
            echo json_encode(["message"=>"invalid request" , "status"=>false]);
        }
        catch(InvalidArgumentException $e)
        {
            http_response_code(400);
            echo json_encode([
                "message" => $e->getMessage(),
                "status" => false ,
            ]);
        }
        catch(PDOException $e)
        {
            http_response_code(500);
            echo json_encode([
                "message" => "Database connection or query failed.",
                "status" => false ,
            ]);
        }
        catch(Throwable $e)
        {
            http_response_code(500);
            error_log((string) $e);
            echo json_encode([
                "message" => "An unexpected server error occurred.",
                "status" => false,
            ]);
        }
    }

    public function fetch_controller() :void
    {
       echo json_encode( $this->connexion_service()->fetch_service() );
    }

    public function receive_controller() :void
    {
        echo json_encode ($this->connexion_service()->receive_service(json_decode(file_get_contents("php://input"),true) ?? [] )) ;
    }

}


?>