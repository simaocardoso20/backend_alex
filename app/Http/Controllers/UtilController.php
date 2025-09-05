<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UtilController extends Controller
{
     public function index() {

        $myName = $this->getUser();

        $loginUser = [
            'name' =>'Alexandra',
            'email' => 'alexandra@gmail.com',
            'phone' => '91111111'
        ];
        $cesaeInfo =$this->getCesaeInfo();

        return view('utils.homepage', compact('myName', 'loginUser','cesaeInfo'));
    }

    public function sayHello(){
        $myName = $this->getUser();
        return view('utils.hello', compact('myName'));
    }

    private function getUser(){
        //query à base de dados para buscar o user
        $myName = 'Alexandra';
        return $myName;

    }

    private function getCesaeInfo(){

        //simula dinamicamente ir à base de dados
        $cesaeInfo = [
        'name' => 'Cesae',
        'address' => 'Rua Ciríaco Cardoso 186, 4150-212 Porto',
        'email' => 'cesae@cesae.pt'
        ];
        return $cesaeInfo;
    }

}
