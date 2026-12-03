<?php

use Livewire\Component;
use App\Ai\Agents\BriefAgent;

new class extends Component
{
    public string $title = 'Brief Prompt';

    public string $content = '';

    public string $reply = '';

    public bool $loading = false;

    public array $history = [];

    public function save()
    {
        $validated = $this->validate([
            'content' => 'required|min:10',
        ]);

        $agentReply = BriefAgent::make()->prompt($this->content);

        $this->reply = $agentReply->text;

        array_push($this->history, [
            'question' => $validated['content'],
            'answer' => $this->reply,
        ]);
    }
};
?>

<div class="relative max-w-lg mx-auto">

    <div class="py-2">
        <a class="font-medium">{{ $title }}</a>
    </div>

    <div class="">
        @foreach($history as $h)
            <flux:card class="mb-6">
                <flux:heading>{{ now() }}</flux:heading>
                <flux:text class="mt-1">{{ $h['question']}}</flux:text>
            </flux:card>
            {{ $h['answer'] }}

            <div class="mb-6">
                Did you liked the answer?
            </div>
        @endforeach

        <div wire:loading>
            <flux:icon.loading />
        </div>
    </div>
    
    <div class="bottom-0">
        <form wire:submit="save">
            <flux:field>
                <flux:label>Ask something</flux:label>
                <flux:input wire:model="content" class="w-full"/>
                <flux:error name="content" />
            </flux:field>

            <div class="mt-6">
                <flux:button type="submit">Send</flux:button>
            </div>
        </form>
    </div>
</div>