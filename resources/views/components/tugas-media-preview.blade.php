@props([
    'tugas',
    'collapsible' => false,
    'open' => true,
    'embedded' => false,
])

<x-media-preview :item="$tugas" :collapsible="$collapsible" :open="$open" :embedded="$embedded" />
