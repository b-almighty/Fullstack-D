<?php
require_once 'session_config.php'; 
function getLevelName($levels, $levelId) {
  foreach ($levels as $level) {
    if ($level["LevelID"] == $levelId) return $level["LevelName"];
  }
  return "Unknown";
}

function getCoursesByLevel($resources, $levels, $levelName) {
  $result = [];
  foreach ($resources as $resource) {
    if (getLevelName($levels, $resource["LevelID"]) == $levelName) {
      $result[] = $resource;
    }
  }
  return $result;
}

function getCourseSummaries($resources, $levels) {
  $summaries = [];
  foreach ($resources as $resource) {
    $summaries[] = $resource["Title"] . " – " .
      getLevelName($levels, $resource["LevelID"]) . ", " .
      formatDuration($resource["DurationWeeks"]);
  }
  return $summaries;
}

function getTotalWeeks($resources) {
  return array_sum(array_column($resources, "DurationWeeks"));
}

function formatDuration($weeks) {
  return $weeks . " weeks";
}
?>