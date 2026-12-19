<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\LaporanBarangHilang;
use App\Services\Support\DatabaseHealthService;
use App\Support\WorkflowStatus;
use Illuminate\Http\Response;
use Throwable;

class SitemapController extends Controller
{
    public function __invoke(DatabaseHealthService $databaseHealthService): Response
    {
        $validStatuses = [
            WorkflowStatus::REPORT_APPROVED,
            WorkflowStatus::REPORT_MATCHED,
            WorkflowStatus::REPORT_CLAIMED,
            WorkflowStatus::REPORT_COMPLETED,
        ];

        $urls = [
            [
                'loc' => route('home'),
                'lastmod' => null,
                'changefreq' => 'daily',
                'priority' => '1.0',
            ],
        ];

        try {
            if ($databaseHealthService->isResponsive()) {
                $foundItems = Barang::query()
                    ->select(['id', 'updated_at'])
                    ->whereIn('status_laporan', $validStatuses)
                    ->where('tampil_di_home', true)
                    ->whereNotNull('verified_by_admin_id')
                    ->whereNotNull('verified_at')
                    ->latest('updated_at')
                    ->limit(1000)
                    ->get();

                foreach ($foundItems as $item) {
                    $urls[] = [
                        'loc' => route('home.found-detail', $item->id),
                        'lastmod' => optional($item->updated_at)->toAtomString(),
                        'changefreq' => 'weekly',
                        'priority' => '0.8',
                    ];
                }

                $lostItems = LaporanBarangHilang::query()
                    ->select(['id', 'updated_at'])
                    ->whereIn('status_laporan', $validStatuses)
                    ->where('tampil_di_home', true)
                    ->whereNotNull('verified_by_admin_id')
                    ->whereNotNull('verified_at')
                    ->latest('updated_at')
                    ->limit(1000)
                    ->get();

                foreach ($lostItems as $item) {
                    $urls[] = [
                        'loc' => route('home.lost-detail', $item->id),
                        'lastmod' => optional($item->updated_at)->toAtomString(),
                        'changefreq' => 'weekly',
                        'priority' => '0.8',
                    ];
                }
            }
        } catch (Throwable) {
            // Keep homepage entry when database query fails temporarily.
        }

        $escape = static fn (string $value): string => htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $lines = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
        ];

        foreach ($urls as $entry) {
            $lines[] = '    <url>';
            $lines[] = '        <loc>'.$escape((string) $entry['loc']).'</loc>';
            if (! empty($entry['lastmod'])) {
                $lines[] = '        <lastmod>'.$escape((string) $entry['lastmod']).'</lastmod>';
            }
            $lines[] = '        <changefreq>'.$escape((string) $entry['changefreq']).'</changefreq>';
            $lines[] = '        <priority>'.$escape((string) $entry['priority']).'</priority>';
            $lines[] = '    </url>';
        }

        $lines[] = '</urlset>';

        $xml = implode("\n", $lines)."\n";

        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
