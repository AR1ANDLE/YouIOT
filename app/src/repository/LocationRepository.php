<?php
    require_once __DIR__ . '/BaseRepository.php';

    class LocationRepository extends Base {
        public function __construct(PDO $pdo){
            parent::__construct($pdo, 'Locations');
        }
    }
?>