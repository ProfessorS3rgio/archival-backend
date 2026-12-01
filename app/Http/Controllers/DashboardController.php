<?php

namespace App\Http\Controllers;

use App\Models\NationalOfficeCommunicationList;
use App\Models\Ordinance;
use App\Models\Resolution;
use App\Models\SystemLog;
use App\Models\DraftOrdinance;
use App\Models\DraftResolution;
use App\Models\Accomplishment;
use App\Models\Project;
use App\Models\MemorandumOfAgreement;
use App\Models\MunicipalityCommunication;
use App\Models\ProvincialOffice;
use App\Models\CommitteeReport;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use App\Support\DocumentActivityYear;

class DashboardController extends Controller
{
    public function index()
    {
        $isLegislator = Auth::user()?->role === 'legislator';
        if ($isLegislator) {
            return Inertia::render('LegislatorDashboard');
        }
        $ordinances = ($isLegislator ? Ordinance::with('files') : Ordinance::query())->get();
        $resolutions = ($isLegislator ? Resolution::with('files') : Resolution::query())->get();
        $draftOrdinances = ($isLegislator ? DraftOrdinance::with('files') : DraftOrdinance::query())->get();
        $draftResolutions = ($isLegislator ? DraftResolution::with('files') : DraftResolution::query())->get();
        $accomplishments = Accomplishment::all();
        $projects = Project::all();
        $moas = MemorandumOfAgreement::all();
        $municipalCommunications = MunicipalityCommunication::all();
        $nationalOfficeCommunications = NationalOfficeCommunicationList::all();
        $provincialOffices = ProvincialOffice::all();
        $committeeReports = CommitteeReport::all();
        $isAdmin = Auth::user()?->role === 'admin';
        $systemLogs = $isAdmin ? SystemLog::with('user')->latest('created_at')->take(5)->get() : collect();

        // Count total staff (admin and staff roles)
        $totalStaff = $isAdmin ? User::whereIn('role', ['admin', 'staff'])->count() : 0;

        // Calculate total files and file size
        $totalFiles = \App\Models\ResolutionFile::query()->whereNotNull('file_size')->count() +
                      \App\Models\OrdinanceFile::query()->whereNotNull('file_size')->count() +
                      \App\Models\DraftResolutionFile::query()->whereNotNull('file_size')->count() +
                      \App\Models\DraftOrdinanceFile::query()->whereNotNull('file_size')->count() +
                      \App\Models\Accomplishment::query()->whereNotNull('file_size')->count() +
                      \App\Models\Project::query()->whereNotNull('file_size')->count() +
                      \App\Models\MemorandumOfAgreement::query()->whereNotNull('file_size')->count() +
                      \App\Models\MunicipalitiesCommunicationList::query()->whereNotNull('file_size')->count() +
                      \App\Models\NationalOfficeCommunicationList::query()->whereNotNull('file_size')->count() +
                      \App\Models\ProvincialOffice::query()->whereNotNull('file_size')->count() +
                      \App\Models\CommitteeReport::query()->whereNotNull('file_size')->count();

        $totalFileSize = \App\Models\ResolutionFile::query()->whereNotNull('file_size')->sum('file_size') +
                         \App\Models\OrdinanceFile::query()->whereNotNull('file_size')->sum('file_size') +
                         \App\Models\DraftResolutionFile::query()->whereNotNull('file_size')->sum('file_size') +
                         \App\Models\DraftOrdinanceFile::query()->whereNotNull('file_size')->sum('file_size') +
                         \App\Models\Accomplishment::query()->whereNotNull('file_size')->sum('file_size') +
                         \App\Models\Project::query()->whereNotNull('file_size')->sum('file_size') +
                         \App\Models\MemorandumOfAgreement::query()->whereNotNull('file_size')->sum('file_size') +
                         \App\Models\MunicipalitiesCommunicationList::query()->whereNotNull('file_size')->sum('file_size') +
                         \App\Models\NationalOfficeCommunicationList::query()->whereNotNull('file_size')->sum('file_size') +
                         \App\Models\ProvincialOffice::query()->whereNotNull('file_size')->sum('file_size') +
                         \App\Models\CommitteeReport::query()->whereNotNull('file_size')->sum('file_size');

        $allDocuments = [
            'ordinances' => $ordinances->map(function ($item) {
                return [
                    'id' => $item->ordinance_id,
                    'title' => $item->title,
                    'type' => 'ordinance',
                    'file_texts' => $item->relationLoaded('files') ? $item->files->pluck('extracted_text')->filter()->values() : [],
                    'search_details' => $item->relationLoaded('files') ? $item->files->pluck('file_name')->filter()->values() : [],
                    'document_number' => $item->ordinance_no,
                    'subject' => $item->subject,
                    'author' => $item->author,
                    'date_approved' => $item->date_approved,
                    'created_at' => $item->created_at,
                    'extracted_text' => $item->extracted_text
                ];
            }),
            'resolutions' => $resolutions->map(function ($item) {
                return [
                    'id' => $item->resolution_id,
                    'title' => $item->title,
                    'type' => 'resolution',
                    'file_texts' => $item->relationLoaded('files') ? $item->files->pluck('extracted_text')->filter()->values() : [],
                    'search_details' => $item->relationLoaded('files') ? $item->files->pluck('file_name')->filter()->values() : [],
                    'document_number' => $item->resolution_no,
                    'subject' => $item->subject,
                    'author' => $item->author,
                    'date_approved' => $item->date_approved,
                    'created_at' => $item->created_at,
                    'extracted_text' => $item->extracted_text
                ];
            }),
            'draftOrdinances' => $draftOrdinances->map(function ($item) {
                return [
                    'id' => $item->ordinance_draft_id,
                    'title' => $item->title,
                    'type' => 'draft-ordinance',
                    'file_texts' => $item->relationLoaded('files') ? $item->files->pluck('extracted_text')->filter()->values() : [],
                    'search_details' => $item->relationLoaded('files') ? $item->files->pluck('file_name')->filter()->values() : [],
                    'author' => $item->author,
                    'created_at' => $item->created_at,
                    'extracted_text' => $item->extracted_text
                ];
            }),
            'draftResolutions' => $draftResolutions->map(function ($item) {
                return [
                    'id' => $item->resolution_draft_id,
                    'title' => $item->title,
                    'type' => 'draft-resolution',
                    'file_texts' => $item->relationLoaded('files') ? $item->files->pluck('extracted_text')->filter()->values() : [],
                    'search_details' => $item->relationLoaded('files') ? $item->files->pluck('file_name')->filter()->values() : [],
                    'author' => $item->author,
                    'created_at' => $item->created_at,
                    'extracted_text' => $item->extracted_text
                ];
            }),
            'accomplishments' => $accomplishments->map(function ($item) {
                return ['id' => $item->accomplish_id, 'title' => $item->title, 'type' => 'accomplishment', 'respondent' => $item->respondent, 'complainant' => $item->complainant, 'search_details' => [$item->file_name], 'created_at' => $item->created_at, 'extracted_text' => $item->extracted_text ?? null];
            }),
            'projects' => $projects->map(function ($item) {
                return ['id' => $item->project_id, 'title' => $item->project_name, 'type' => 'project', 'respondent' => $item->respondent, 'complainant' => $item->complainant, 'search_details' => [$item->code_no, $item->district, $item->location, $item->source_fund, $item->source_type], 'created_at' => $item->created_at, 'extracted_text' => $item->extracted_text ?? null];
            }),
            'moas' => $moas->map(function ($item) {
                return ['id' => $item->moa_id, 'title' => $item->title, 'type' => 'moa', 'document_number' => $item->resolution_no, 'created_at' => $item->created_at, 'extracted_text' => $item->extracted_text ?? null];
            }),
            'municipalCommunications' => $municipalCommunications->map(function ($item) {
                return ['id' => $item->municipalitites_communication_id, 'title' => $item->title, 'type' => 'municipal-communication', 'subject' => $item->subject, 'search_details' => [$item->file_name], 'created_at' => $item->created_at, 'extracted_text' => $item->extracted_text ?? null];
            }),
            'nationalOfficeCommunications' => $nationalOfficeCommunications->map(function ($item) {
                return ['id' => $item->national_offices_id, 'title' => $item->title, 'type' => 'national-office-communication', 'document_number' => $item->provincial_resolution_no, 'subject' => $item->subject, 'search_details' => [$item->file_name], 'created_at' => $item->created_at, 'extracted_text' => $item->extracted_text ?? null];
            }),
            'provincialOffices' => $provincialOffices->map(function ($item) {
                return ['id' => $item->provincial_offices_list_id, 'title' => $item->title, 'type' => 'provincial-office', 'subject' => $item->subject, 'created_at' => $item->created_at, 'extracted_text' => $item->extracted_text ?? null];
            }),
            'committeeReports' => $committeeReports->map(function ($item) {
                return ['id' => $item->report_id, 'title' => $item->title, 'type' => 'committee-report', 'document_number' => $item->committee_report_no, 'subject' => $item->subject, 'created_at' => $item->created_at, 'extracted_text' => $item->extracted_text ?? null];
            }),
        ];

        foreach ($allDocuments as $type => $documents) {
            $allDocuments[$type] = $documents->map(function ($document) {
                $document['activity_year'] = DocumentActivityYear::fromDates(
                    $document['date_approved'] ?? null,
                    $document['created_at'] ?? null,
                );
                return $document;
            });
        }
        $availableYears = collect($allDocuments)->flatMap(fn ($documents) => $documents)
            ->pluck('activity_year')->filter(fn ($year) => $year !== null)
            ->unique()->sortDesc()->values()->all();

        $dashboardPage = Auth::user()?->role === 'legislator'
            ? 'LegislatorDashboard'
            : 'Dashboard';

        return Inertia::render($dashboardPage, [
            'stats' => [
                'ordinances' => $ordinances->count(),
                'resolutions' => $resolutions->count(),
                'draftOrdinances' => $draftOrdinances->count(),
                'draftResolutions' => $draftResolutions->count(),
                'accomplishments' => $accomplishments->count(),
                'projects' => $projects->count(),
                'moas' => $moas->count(),
                'municipalCommunications' => $municipalCommunications->count(),
                'nationalOfficeCommunications' => $nationalOfficeCommunications->count(),
                'provincialOffices' => $provincialOffices->count(),
                'committeeReports' => $committeeReports->count(),
                'totalFiles' => $totalFiles,
                'totalFileSize' => $totalFileSize,
                'totalStaff' => $totalStaff,
            ],
            'allDocuments' => $allDocuments,
            'recentOrdinances' => $ordinances->take(5),
            'recentResolutions' => $resolutions->take(5),
            'recentOrdinanceDrafts' => $draftOrdinances->take(5),
            'recentResolutionDrafts' => $draftResolutions->take(5),
            'recentAccomplishments' => $accomplishments->take(5),
            'recentProjects' => $projects->take(5),
            'recentMoas' => $moas->take(5),
            'recentMunicipalCommunications' => $municipalCommunications->take(5),
            'recentNationalOfficeCommunications' => $nationalOfficeCommunications->take(5),
            'recentProvincialOffices' => $provincialOffices->take(5),
            'recentCommitteeReports' => $committeeReports->take(5),
            'recentSystemLogs' => $systemLogs,
            'availableYears' => $availableYears,
            'availableAuthors' => $this->getAvailableAuthors($ordinances, $resolutions, $draftOrdinances, $draftResolutions),
        ]);
    }

    public function legislatorSearch(Request $request, \App\Services\LegislatorDocumentSearch $search)
    {
        abort_unless($request->user()?->role === 'legislator', 403);
        $filters = $request->validate([
            'q' => 'nullable|string|max:200',
            'type' => 'nullable|string|max:50',
            'year' => 'nullable|integer|min:1000|max:9999',
            'author' => 'nullable|string|max:255',
            'page' => 'nullable|integer|min:1|max:100000',
        ]);

        return response()->json($search->search($filters));
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt(['username' => $request->username, 'password' => $request->password], $request->remember)) {
            $request->session()->regenerate();

            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'username' => 'The provided credentials do not match our records.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    /**
     * Get unique authors from all documents using efficient database queries
     */
    private function getAvailableAuthors($ordinances, $resolutions, $draftOrdinances, $draftResolutions)
    {
        // Use raw SQL UNION queries for maximum performance
        $authors = \App\Models\Ordinance::query()
            ->select('author')
            ->whereNotNull('author')
            ->where('author', '!=', '')
            ->union(
                \App\Models\Resolution::query()
                    ->select('author')
                    ->whereNotNull('author')
                    ->where('author', '!=', '')
            )
            ->union(
                \App\Models\DraftOrdinance::query()
                    ->select('author')
                    ->whereNotNull('author')
                    ->where('author', '!=', '')
            )
            ->union(
                \App\Models\DraftResolution::query()
                    ->select('author')
                    ->whereNotNull('author')
                    ->where('author', '!=', '')
            )
            ->distinct()
            ->orderBy('author')
            ->pluck('author')
            ->filter()
            ->toArray();

        // Split semicolon-separated authors and collect unique individual names
        $individualAuthors = [];
        $uniqueAuthors = [];

        foreach ($authors as $authorString) {
            // Split by semicolon and trim each author
            $splitAuthors = array_map('trim', explode(';', $authorString));

            foreach ($splitAuthors as $individualAuthor) {
                if (!empty($individualAuthor) && !in_array($individualAuthor, $uniqueAuthors)) {
                    $uniqueAuthors[] = $individualAuthor;
                }
            }
        }

        // Sort the unique authors alphabetically
        sort($uniqueAuthors);

        return $uniqueAuthors;
    }
    }
