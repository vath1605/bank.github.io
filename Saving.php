<?php 
    require 'Account.php';
    class Saving extends Wallet{
        private $saving;

        public function __construct($name, $pass, $wallet, $saving){
            parent::__construct($name,$pass, $wallet);
            $this-> saving = $saving;
        }

        public function deposite($saving){
            $this->saving += $saving;
        }

        public function withdraw($saving){
            if($saving <= $this->saving){
                $this->saving -= $saving;
            }
        }
        public function getAmount(){
            return $this->saving;
        }
    }   
?>