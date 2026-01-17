<?php
    class Result {
        private $results = [];

        public function processResulstData(array $resultsData) : void {

            foreach ($resultsData as $result) {
                $this->results[] = [
                    'athlete' => $result['athlete'],
                    'event' => $result['event'],
                    'medal' => $result['medal']
                ];
            }
        }

        public function getResults() : array {
            return $this->results;
        }
    }
?>