<?php

use function Livewire\Volt\{state, mount};

state(['word']);

mount(function () {
    $this->word_reverse = implode('', array_reverse(mb_str_split($this->word, 1, 'UTF-8')));
});

?>

<div>
    <h1>元の値</h1>
    <p>
        {{ $word }}
    </p>
    <h1>文字を反転</h1>
    <p>
        {{ $this->word_reverse }}
    </p>
</div>
