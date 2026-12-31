<?php

function cleanOutput() {
    return htmlspecialchars((string)( ?? ''), ENT_QUOTES, 'UTF-8');
}

function getItemsByCategory(, ) {
    return array_filter(
        ,
        fn() => ['category'] === 
    );
}

function getItemSummaries() {
    return array_map(
        fn() => ['title'] . ' - ' . ['description'],
        
    );
}

function getItemCount() {
    return array_reduce(
        ,
        fn(, ) =>  + 1,
        0
    );
}
?>