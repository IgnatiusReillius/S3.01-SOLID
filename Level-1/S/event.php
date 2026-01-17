<?php
    class Event {
        private $events = [];

        public function processEventsData(array $eventsData) : void {

            foreach ($eventsData as $event) {
                $this->events[] = [
                    'event' => $event['event'], 
                    'date' => $event['date']
                ];
            }
        }
        public function getEvents() : array {
            return $this->events;
        }
    }
?>