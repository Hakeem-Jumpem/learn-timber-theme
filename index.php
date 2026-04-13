<?php

$data = [
    'title' => get_the_title(),
];

Timber::render( 'index.twig', $data );