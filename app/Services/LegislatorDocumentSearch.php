<?php

namespace App\Services;

use App\Models\Accomplishment;
use App\Models\CommitteeReport;
use App\Models\DraftOrdinance;
use App\Models\DraftResolution;
use App\Models\MemorandumOfAgreement;
use App\Models\MunicipalityCommunication;
use App\Models\NationalOfficeCommunicationList;
use App\Models\Ordinance;
use App\Models\Project;
use App\Models\ProvincialOffice;
use App\Models\Resolution;
use App\Support\DocumentActivityYear;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;

class LegislatorDocumentSearch
{
    // Fields mirror the archive's document lists, including legacy model identifiers.
    private const TYPES = [
        'ordinance' => [Ordinance::class, 'ordinance_id', 'title', 'ordinance_no', ['subject', 'author'], true, 'Ordinance'],
        'resolution' => [Resolution::class, 'resolution_id', 'title', 'resolution_no', ['subject', 'author'], true, 'Resolution'],
        'draft-ordinance' => [DraftOrdinance::class, 'ordinance_draft_id', 'title', null, ['author', 'subject'], true, 'Draft Ordinance'],
        'draft-resolution' => [DraftResolution::class, 'resolution_draft_id', 'title', null, ['author', 'subject'], true, 'Draft Resolution'],
        'accomplishment' => [Accomplishment::class, 'accomplish_id', 'title', null, ['respondent', 'complainant', 'file_name'], false, 'Administrative Case'],
        'project' => [Project::class, 'project_id', 'project_name', 'code_no', ['respondent', 'complainant', 'district', 'location', 'source_fund', 'source_type'], false, 'Boundary Dispute'],
        'moa' => [MemorandumOfAgreement::class, 'moa_id', 'title', 'resolution_no', ['file_name'], false, 'Memorandum of Agreement'],
        'municipal-communication' => [MunicipalityCommunication::class, 'municipalitites_communication_id', 'title', null, ['subject', 'file_name'], false, 'Municipal Communication'],
        'national-office-communication' => [NationalOfficeCommunicationList::class, 'national_offices_id', 'title', 'provincial_resolution_no', ['subject', 'file_name'], false, 'National Office Communication'],
        'provincial-office' => [ProvincialOffice::class, 'provincial_offices_list_id', 'title', null, ['subject', 'file_name'], false, 'Provincial Office'],
        'committee-report' => [CommitteeReport::class, 'report_id', 'title', 'committee_report_no', ['subject', 'file_name'], false, 'Committee Report'],
    ];

    public function search(array $filters): array
    {
        $queryText = trim($filters['q'] ?? '');
        $terms = $queryText === '' ? [] : preg_split('/\s+/u', mb_strtolower($queryText));
        $matches = collect();
        $textColumns = [];

        foreach (self::TYPES as $type => [$model, $id, $title, $number, $fields, $files, $label]) {
            $builder = $model::query();
            $columns = array_unique(array_filter([$title, $number, ...$fields, 'created_at']));
            $textColumns[$type] = ! in_array($type, ['draft-ordinance', 'draft-resolution'], true)
                || Schema::hasColumn($builder->getModel()->getTable(), 'extracted_text');
            if ($textColumns[$type]) $columns[] = 'extracted_text';
            if (in_array($type, ['ordinance', 'resolution'], true)) $columns[] = 'date_approved';
            foreach ($terms as $term) {
                $builder->where(function (Builder $query) use ($columns, $term, $files, $type, $label) {
                    // Type labels are searchable just like the previous dashboard search.
                    if (str_contains(mb_strtolower($type.' '.$label), $term)) {
                        $query->whereRaw('1 = 1');
                        return;
                    }
                    foreach ($columns as $column) {
                        $query->orWhereRaw('INSTR(LOWER(COALESCE('.$query->getQuery()->getGrammar()->wrap($column).", '')), ?) > 0", [$term]);
                    }
                    if ($files) {
                        $query->orWhereHas('files', function (Builder $fileQuery) use ($term) {
                            $fileQuery->whereRaw("INSTR(LOWER(COALESCE(file_name, '')), ?) > 0", [$term])
                                ->orWhereRaw("INSTR(LOWER(COALESCE(extracted_text, '')), ?) > 0", [$term]);
                        });
                    }
                });
            }

            $select = [$id, $title, 'created_at'];
            if ($number) $select[] = $number;
            if (in_array('author', $fields, true)) $select[] = 'author';
            if (in_array($type, ['ordinance', 'resolution'], true)) $select[] = 'date_approved';
            foreach ($builder->get(array_unique($select)) as $record) {
                $matches->push([
                    'id' => $record->{$id}, 'type' => $type, 'title' => $record->{$title},
                    'document_number' => $number ? $record->{$number} : null,
                    'author' => $record->author ?? null, 'created_at' => $record->created_at,
                    'activity_year' => DocumentActivityYear::fromDates($record->date_approved ?? null, $record->created_at),
                ]);
            }
        }

        $matchesFilter = static function (array $item, string $excluded) use ($filters): bool {
            if ($excluded !== 'type' && ! empty($filters['type']) && $item['type'] !== $filters['type']) return false;
            if ($excluded !== 'year' && ! empty($filters['year']) && $item['activity_year'] !== (int) $filters['year']) return false;
            if ($excluded !== 'author' && ! empty($filters['author'])) {
                $authors = array_map(fn ($value) => mb_strtolower(trim($value)), explode(';', $item['author'] ?? ''));
                if (! in_array(mb_strtolower($filters['author']), $authors, true)) return false;
            }
            return true;
        };
        $types = $matches->filter(fn ($item) => $matchesFilter($item, 'type'))->pluck('type')->unique()->values();
        $years = $matches->filter(fn ($item) => $matchesFilter($item, 'year'))->pluck('activity_year')->filter()->unique()->sortDesc()->values();
        $authors = $matches->filter(fn ($item) => $matchesFilter($item, 'author'))->pluck('author')->filter()
            ->flatMap(fn ($value) => array_map('trim', explode(';', $value)))->filter()->unique()->sort()->values();
        $filtered = $matches->filter(fn ($item) => $matchesFilter($item, ''))->values();
        $lowerQuery = mb_strtolower($queryText);
        $score = static function ($item) use ($lowerQuery) {
            if ($lowerQuery === '') return 0;
            $number = mb_strtolower($item['document_number'] ?? '');
            $title = mb_strtolower($item['title'] ?? '');
            if ($number === $lowerQuery) return 300;
            if ($number !== '' && str_contains($number, $lowerQuery)) return 200;
            return str_contains($title, $lowerQuery) ? 100 : 0;
        };
        $filtered = $filtered->sort(function ($a, $b) use ($score) {
            return ($score($b) <=> $score($a)) ?: (strcmp((string) $b['created_at'], (string) $a['created_at'])) ?: strcmp($a['type'], $b['type']) ?: ($b['id'] <=> $a['id']);
        })->values();
        $page = max(1, (int) ($filters['page'] ?? 1));
        $pageItems = $filtered->forPage($page, 30)->values();
        if ($terms !== []) {
            foreach ($pageItems->groupBy('type') as $type => $items) {
                [$model, $id, , , , $files] = self::TYPES[$type];
                $builder = $model::query()->whereIn($id, $items->pluck('id'));
                if ($files) $builder->with('files');
                $hasText = $textColumns[$type];
                $records = $builder->get($hasText ? [$id, 'extracted_text'] : [$id])->keyBy($id);
                foreach ($items as $item) {
                    $record = $records->get($item['id']);
                    if (! $record) continue;
                    $texts = collect([$hasText ? $record->extracted_text : null]);
                    if ($files) $texts = $texts->concat($record->files->pluck('extracted_text'));
                    foreach ($texts->filter() as $text) {
                        $text = preg_replace('/\s+/u', ' ', $text) ?? $text;
                        $position = mb_stripos($text, $terms[0]);
                        if ($position !== false) {
                            $start = max(0, $position - 70);
                            $snippet = mb_substr($text, $start, 180);
                            $key = $pageItems->search(fn ($entry) => $entry['type'] === $type && $entry['id'] === $item['id']);
                            if ($key !== false) {
                                $updated = $pageItems[$key];
                                $updated['excerpt'] = ($start > 0 ? '…' : '').$snippet.(mb_strlen($text) > $start + 180 ? '…' : '');
                                $pageItems[$key] = $updated;
                            }
                            break;
                        }
                    }
                }
            }
        }
        return ['data' => $pageItems, 'total' => $filtered->count(), 'page' => $page,
            'types' => $types, 'years' => $years, 'authors' => $authors];
    }
}
