<?php

namespace App\Services\AI;

use App\Models\ChatbotKnowledgeItem;
use Illuminate\Support\Collection;

class KnowledgeBaseService
{
    /**
     * Retrieve top matching knowledge base entries for RAG grounding.
     *
     * @return Collection<int, ChatbotKnowledgeItem>
     */
    public function search(string $query, int $limit = 3): Collection
    {
        $terms = collect(preg_split('/[\s,.;:?!]+/u', mb_strtolower($query)) ?: [])
            ->filter(fn (string $t) => mb_strlen($t) >= 3)
            ->unique()
            ->values();

        $items = ChatbotKnowledgeItem::query()->where('is_active', true)->get();

        if ($terms->isEmpty()) {
            return $items->take($limit);
        }

        return $items
            ->map(function (ChatbotKnowledgeItem $item) use ($terms): array {
                $haystack = mb_strtolower($item->title.' '.$item->content.' '.implode(' ', $item->keywords ?? []));
                $score = 0;
                foreach ($terms as $term) {
                    if (str_contains($haystack, $term)) {
                        $score += str_contains(mb_strtolower($item->title), $term) ? 3 : 1;
                    }
                }

                return ['item' => $item, 'score' => $score];
            })
            ->filter(fn (array $row) => $row['score'] > 0)
            ->sortByDesc('score')
            ->take($limit)
            ->pluck('item')
            ->values();
    }
}
