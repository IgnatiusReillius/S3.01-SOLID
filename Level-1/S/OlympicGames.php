<?php
    class OlympicGames {

        public function __construct(
            private Athlete $athletes, 
            private Event $events, 
            private Result $results
        ) {}

        public function processOlympicData() : void  {

            echo "Olympic Games Results:\n";
            foreach ($this->events->getEvents() as $event){
                    echo "Event: " . $event["event"] . " on " . $event["date"] . "\n";
                    foreach ($this->results->getResults() as $result) {
                        foreach ($this->athletes->getAthletes() as $athlete){
                            if ($result["event"] === $event["event"] && $result["athlete"] === $athlete["name"]) {
                                echo "- " . $result["athlete"] . " from " . $athlete["country"] . " won " . $result["medal"] . "\n";
                            }   
                        }
                    }
                }
        }
    }
?>