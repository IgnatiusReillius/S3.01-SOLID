<?php
    require_once __DIR__ . "/./athlete.php";
    require_once __DIR__ . "/./event.php";
    require_once __DIR__ . "/./result.php";
    require_once __DIR__ . "/./OlympicGames.php";

    $athletesData = [
        ['name' => 'Usain Bolt', 'country' => 'Jamaica'],
        ['name' => 'Michael Phelps', 'country' => 'USA']
    ];

    $eventsData = [
        ['event' => '100m Sprint', 'date' => '2024-08-01'],
        ['event' => 'Swimming', 'date' => '2024-08-02']
    ];

    $resultsData = [
        ['athlete' => 'Usain Bolt', 'event' => '100m Sprint', 'medal' => 'Gold'],
        ['athlete' => 'Michael Phelps', 'event' => 'Swimming', 'medal' => 'Gold']
    ];

    $athletes = new Athlete();
    $athletes->processAthletesData($athletesData);       

    $events = new Event();
    $events->processEventsData($eventsData);

    $results = new Result();
    $results->processResulstData($resultsData);

    $olympics = new OlympicGames($athletes, $events, $results);

    $olympics->processOlympicData();
?>