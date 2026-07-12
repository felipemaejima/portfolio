<?php

namespace App\Modules\Cv\Services;

use App\Modules\Auth\Services\Contracts\ProfileService;
use App\Modules\Cv\Services\Contracts\CvGenerator;
use App\Modules\Education\Services\Contracts\EducationService;
use App\Modules\Experience\Services\Contracts\ExperienceService;
use App\Modules\Service\Services\Contracts\ServiceCatalog;
use App\Modules\Skill\Services\Contracts\SkillService;
use App\Support\Storage\Contracts\MediaStorage;
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * Builds the CV from the current profile, experience, education, skills and
 * services — always reflecting live data (global §4) — renders it with dompdf,
 * and hands the bytes to the media storage. Returns the stored path.
 */
class DompdfCvGenerator implements CvGenerator
{
    public function __construct(
        private readonly ProfileService $profiles,
        private readonly ExperienceService $experiences,
        private readonly EducationService $education,
        private readonly SkillService $skills,
        private readonly ServiceCatalog $services,
        private readonly MediaStorage $storage,
    ) {}

    public function generate(): string
    {
        $pdf = Pdf::loadView('cv.document', [
            'profile' => $this->profiles->publicProfile(),
            'experiences' => $this->experiences->list(),
            'education' => $this->education->list(),
            'categories' => $this->skills->listCategories(),
            'services' => $this->services->list(),
        ]);

        return $this->storage->put(
            'cv/curriculo-'.now()->format('YmdHis').'.pdf',
            $pdf->output(),
        );
    }
}
