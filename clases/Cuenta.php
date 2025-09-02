<?php

    class Cuenta {
        //Estado (variables miembro)
        private $saldo;
        private $titular;
        private $dniTitular;

        private static $interes=0.05;



        // Comportamiento (métodos)
        public function __construct($titular, $dniTitular, $saldo=0)
        {
            $this->dniTitular=$dniTitular;
            $this->titular=$titular;
            $this->saldo=$saldo;
        }

        public function ingresar($cantidad){
            if ($cantidad >0) {
                $this->saldo = $this->saldo + $cantidad;
            }
        }

        public function reintegro($cantidad) {
            if ($this->saldo>=$cantidad) {
                $this->saldo = $this->saldo - $cantidad;
            }
        }

        
        public function calculaInteresAnual() {
            return $this->saldo * self::$interes*1;
        }
    
        // Método que transfiere saldo a otra cuenta
        public function transfiere($cuentaDestino, $cantidad){
            if ($this->saldo >=$cantidad) {
                // Primera opcion
                $this->saldo = $this->saldo-$cantidad;
                $cuentaDestino->saldo=$cuentaDestino->saldo+$cantidad;

                // segunda opcion
                /*$this->reintegro($cantidad);
                $cuentaDestino->ingreso($cantidad);*/
            }
        }


        // Getters y setters
        public function getSaldo() {
            return $this->saldo;
        }

    
        // no definimos el setter del saldo



        /**
         * Get the value of titular
         */
        public function getTitular()
        {
                return $this->titular;
        }

        /**
         * Set the value of titular
         */
        public function setTitular($titular): self
        {
                $this->titular = $titular;
                return $this;
        }

        /**
         * Get the value of dniTitular
         */
        public function getDniTitular()
        {
                return $this->dniTitular;
        }

        /**
         * Set the value of dniTitular
         */
        public function setDniTitular($dniTitular): self
        {
                $this->dniTitular = $dniTitular;

                return $this;
        }

        public function __toString() {
            // sintaxis heredoc
            return <<<END
               <ul>
                   <li> Dni Titular: {$this->dniTitular} </li>
                   <li> Nombre Titular: {$this->titular} </li>
                   <li> Saldo: {$this->saldo} </li>
                </ul>
            END;
        }

        /**
         * Get the value of interes
         *
         * @return $interes
         */
        public static function getInteres()
        {
                return self::$interes;
        }

        /**
         * Set the value of interes
         *
         * @param $interes $interes
         */
        public static function setInteres($interes)
        {
                self::$interes = $interes;
        }
    }
?>