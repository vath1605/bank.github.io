<?php 
    abstract class Account{
        protected $name;
        protected $pass;    
        
        public function __construct($name,$pass){
            $this->name = $name;
            $this->pass = $pass;
        }
        public abstract function deposite($amount);
        public abstract function withdraw($amount);
        public abstract function getAmount();
    }
?>