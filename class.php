<?php

abstract class Category{
    
    public function __construct(){

    }

    abstract public function getMyCategory();
}

class Attualità extends Category{

    public function __construct(){
        parent::__construct();
    }

     public function getMyCategory(){
            echo "Attualità \n";
        }
}

class Sport extends Category{

    public function __construct(){
        parent::__construct();
    }

     public function getMyCategory(){
        echo "Sport \n";
        }
}

class Gossip extends Category{

    public function __construct(){
        parent::__construct();
    }

    public function getMyCategory(){
        echo "Gossip \n";
        }
}

class Storia extends Category{

    public function __construct(){
        parent::__construct();
    }

    public function getMyCategory(){
        echo "Storia \n";
        }
}

$miaCategoria1 = new Sport();
$miaCategoria2 = new Attualità();
$miaCategoria3 = new Storia();
$miaCategoria4 = new Gossip();

$miaCategoria1->getMyCategory();
$miaCategoria2->getMyCategory();
$miaCategoria3->getMyCategory();
$miaCategoria4->getMyCategory();
