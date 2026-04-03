<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;

class LaunchpadPlanPdfService
{
    public function generate(array $data): string
    {
        $pdf = Pdf::loadView('pdf.launchpad-plan', $data)
            ->setPaper('a4')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('defaultFont', 'Helvetica');

        $slug = preg_replace('/[^a-z0-9]+/', '-', strtolower($data['business_name'] ?? 'business'));
        $filename = trim($slug, '-') . '-launchpad-plan.pdf';

        $directory = storage_path('app/launchpad/plans/' . $data['session_token']);

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $path = $directory . '/' . $filename;
        $pdf->save($path);

        return $path;
    }

    public function getLatestPlan(string $token): ?string
    {
        $directory = storage_path('app/launchpad/plans/' . $token);

        if (! is_dir($directory)) {
            return null;
        }

        $files = glob($directory . '/*-launchpad-plan.pdf');

        if (empty($files)) {
            return null;
        }

        // Return the most recently modified plan
        usort($files, fn ($a, $b) => filemtime($b) - filemtime($a));

        return $files[0];
    }

    public function getAllPlans(string $token): array
    {
        $directory = storage_path('app/launchpad/plans/' . $token);

        if (! is_dir($directory)) {
            return [];
        }

        $files = glob($directory . '/*-launchpad-plan.pdf');
        usort($files, fn ($a, $b) => filemtime($b) - filemtime($a));

        return $files;
    }
}
