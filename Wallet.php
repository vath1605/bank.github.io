<?php 
    require 'Account.php';
    class Wallet extends Account{
        protected $wallet;
        public function __construct($name, $pass, $wallet){
            parent::__construct($name,$pass);
            $this->wallet = $wallet;
        }
        public function deposite($wallet){
            $this-> wallet += $wallet;
        }
        public function withdraw($wallet){
            if($wallet <= $this->wallet){
                $this-> wallet -= $wallet;
            }
        }
        public function getAmount(){
            return $this->wallet;
        }
    }
?>