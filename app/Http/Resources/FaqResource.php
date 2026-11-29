<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class FaqResource extends LocalizedResource
{
    public function toArray(Request $request): array
    {
        return ['id' => $this->id, 'question' => $this->t('question'), 'answer' => $this->t('answer')];
    }
}
