<?php

class database
{
    private const host = "localhost" ;
    private const password = "baba123" ;
    private const root = "root" ;
    private const name_db = "project_1" ;

    private static ?PDO $connexion = NULL ;

    public static function get_connexion() : PDO
    {
        if(self::$connexion === NULL)
        {
            self::$connexion = new PDO(
                "mysql:host=" . self::host . ";dbname=" . self::name_db . ";charset=utf8" ,
                self::root , self::password ,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION ,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        }
        return self::$connexion ;
    } 
}
?>