<?php
    interface Entity
    {
        public function toArray() : array;

        public function setID(int $id) : void;

        public function getID() : int;
    }
?>