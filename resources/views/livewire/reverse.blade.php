<?php

use function Livewire\Volt\{state, mount};

state(['word' => '', 'reversed' => '']);

mount(function(string $word) {
    $this->word = $word;
    $chars = preg_split('//u', $word, -1, PREG_SPLIT_NO_EMPTY);
    $this->reversed = $chars ? implode('', array_reverse($chars)) : $word;

});


?>

<div>
    <h1>文字反転アプリ</h1>

    <h2>元の値</h2>
    <p>{{ $word }}</p>

    <h2>反転した値</h2>
    <p>{{ $reversed }}</p>

</div>
