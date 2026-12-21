<?php
namespace App\Http\Controllers ;
use App\Services\CalculatriceService ;

class CalculatriceController 
{
    public function index()
    {
        $variable = new CalculatriceService() ;
        $result = $variable->add(15,10) ;
        return view('calculatrice' , compact('result'));
    }
}

?>