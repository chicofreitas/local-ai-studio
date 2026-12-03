<?php

use Livewire\Component;
use Laravel\Ai\Streaming\Events\TextDelta;
use App\Ai\Agents\BriefAgent;
use Illuminate\Support\Facades\Log;

new class extends Component
{
	public $title = 'Brief Prompt';

    public $prompt = '';
 
    public $question = '';
 
    public $answer = '';

    public bool $isGenerating = true;
 
    function submitPrompt()
    {
		$this->answer = '';

        $this->question = $this->prompt;
 
        $this->prompt = '';
 
        $this->js('$wire.ask()');
    }
 
    function ask()
    {
		$answer = '';

        foreach (BriefAgent::make()->stream($this->question) as $event) {
			if (! $event instanceof TextDelta) {
				continue;
			}

			if ($this->isGenerating) {
                $this->isGenerating = false;
				$this->dispatch('ai-started-typing');
            }

			$answer .= $event->delta;

			$this->stream(
				to: 'answer',
				content: $event->delta,
			);
		}

		$this->answer = $answer;
    }
}
?>

<div
	class="relative max-w-lg mx-auto"
>
	<div class="py-2">
		<a class="font-medium">{{ $title }}</a>
	</div>

	<section>

		@if ($question)
			<article>
				<flux:card class="mb-6">
                	<flux:heading>{{ now() }}</flux:heading>
					<flux:text class="mt-1">{{ $question }}</flux:text>
				</flux:card>

				@if ($isGenerating)
				<div
					class="my-6"
				>
					Thinking...
				</div>

				<flux:skeleton.group animate="shimmer" class="flex items-center gap-4">
					<div class="flex-1">
						<flux:skeleton.line />
						<flux:skeleton.line class="w-1/2" />
					</div>
				</flux:skeleton.group>
				@endif

				<hgroup>
					<div
						wire:stream="answer"
					>{{ $answer }}</div> 
				</hgroup>
			</article>
		@endif
	</section>

	<form wire:submit="submitPrompt" x-on:submit="isReasoning = true">
		<flux:field>
			<flux:label>Ask something</flux:label>
			<flux:input wire:model="prompt" class="w-full"/>
			<flux:error name="prompt" />
		</flux:field>

		<div class="mt-6">
			<flux:button type="submit">Send</flux:button>
		</div>

		<!-- <input wire:model="prompt" type="text" placeholder="Send a message" autofocus> -->
	</form>
</div>