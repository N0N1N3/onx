<?php 
$cnf["apikey"] = "";
$cnf["lang"] = "en";
$cnf["timezone"] = "Europe/Berlin";
$cnf["adult"] = false;
$cnf["debug"] = false;
$cnf["appender"]["movie"] = [ "account_states", "alternative_titles", "credits", "images", "keywords", "release_dates", "videos", "translations", "similar", "reviews", "lists", "changes", "rating" ];
$cnf["appender"]["tvshow"] = [ "account_states", "alternative_titles", "changes", "content_rating", "credits", "external_ids", "images", "keywords", "rating", "similar", "translations", "videos" ];
$cnf["appender"]["season"] = [ "changes", "account_states", "credits", "external_ids", "images", "videos" ];
$cnf["appender"]["episode"] = [ "changes", "account_states", "credits", "external_ids", "images", "rating", "videos" ];
$cnf["appender"]["person"] = [ "movie_credits", "tv_credits", "combined_credits", "external_ids", "images", "tagged_images", "changes" ];
$cnf["appender"]["collection"] = [ "images" ];
$cnf["appender"]["company"] = [ "movies" ];

