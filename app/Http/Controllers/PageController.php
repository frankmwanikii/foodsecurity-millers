<?php

namespace App\Http\Controllers;

use App\KenyaLocations;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home');
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function maize(): View
    {
        return view('pages.maize');
    }

    public function feeds(): View
    {
        return view('pages.feeds');
    }

    public function partnership(): View
    {
        return view('pages.partnership', [
            'counties' => KenyaLocations::counties(),
            'locationAreas' => KenyaLocations::all(),
        ]);
    }

    public function media(Request $request): View|RedirectResponse
    {
        $search = mb_substr(trim($request->string('q')->toString()), 0, 80);
        $gallerySlug = $request->string('gallery')->toString();
        $galleries = collect($this->galleries());
        $gallery = $gallerySlug !== ''
            ? $galleries->firstWhere('slug', $gallerySlug)
            : $galleries->first();
        $galleryMissing = $gallery === null;
        $sort = $request->string('sort')->toString();
        $sortOptions = ['default', 'title-asc', 'title-desc', 'portrait', 'landscape'];

        if (! in_array($sort, $sortOptions, true)) {
            $sort = 'default';
        }

        $queryParams = array_filter([
            'gallery' => $gallerySlug !== '' ? ($gallery['slug'] ?? $gallerySlug) : null,
            'q' => $search !== '' ? $search : null,
            'sort' => $sort !== 'default' ? $sort : null,
        ], fn (mixed $value): bool => $value !== null && $value !== '');

        if ($galleryMissing) {
            return view('pages.media', [
                'gallery' => null,
                'galleryMissing' => true,
                'photos' => null,
                'galleryPhotos' => [],
                'search' => $search,
                'sort' => $sort,
            ]);
        }

        $photos = $this->sortedGalleryPhotos(collect($gallery['photos']), $search, $sort, $gallery['title']);
        $paginated = $this->paginateGalleryItems($photos, $request->integer('page', 1), 7, $queryParams);

        if ($paginated instanceof RedirectResponse) {
            return $paginated;
        }

        return view('pages.media', [
            'gallery' => $gallery,
            'galleryMissing' => false,
            'photos' => $paginated,
            'galleryItems' => $photos->values(),
            'galleryPhotos' => $photos->map(fn (array $photo): array => [
                ...$photo,
                'src' => asset($photo['src']),
            ])->values(),
            'search' => $search,
            'sort' => $sort,
        ]);
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $items
     * @param  array<string, string>  $queryParams
     */
    private function paginateGalleryItems(Collection $items, int $page, int $perPage, array $queryParams): LengthAwarePaginator|RedirectResponse
    {
        $lastPage = max(1, (int) ceil($items->count() / $perPage));

        if ($items->isNotEmpty() && ($page < 1 || $page > $lastPage)) {
            $redirectQuery = $queryParams;

            if ($page > $lastPage && $lastPage > 1) {
                $redirectQuery['page'] = $lastPage;
            }

            return redirect()->route('media', $redirectQuery);
        }

        $page = min(max($page, 1), $lastPage);

        return new LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            ['path' => route('media'), 'query' => $queryParams]
        );
    }

    /**
     * @param  Collection<int, array{src: string, alt: string, width: int, height: int}>  $photos
     * @return Collection<int, array{src: string, alt: string, width: int, height: int}>
     */
    private function sortedGalleryPhotos(Collection $photos, string $search, string $sort, string $galleryTitle): Collection
    {
        $needle = mb_strtolower($search);
        $galleryNeedle = mb_strtolower($galleryTitle);

        $photos = $photos->filter(function (array $photo) use ($needle, $galleryNeedle): bool {
            if ($needle === '') {
                return true;
            }

            return str_contains(mb_strtolower($photo['alt']), $needle)
                || str_contains($galleryNeedle, $needle);
        })->values();

        return match ($sort) {
            'title-asc' => $photos->sortBy(fn (array $photo): string => mb_strtolower($photo['alt']))->values(),
            'title-desc' => $photos->sortByDesc(fn (array $photo): string => mb_strtolower($photo['alt']))->values(),
            'portrait' => $photos->sortBy(fn (array $photo): int => $photo['height'] > $photo['width'] ? 0 : 1)->values(),
            'landscape' => $photos->sortBy(fn (array $photo): int => $photo['width'] >= $photo['height'] ? 0 : 1)->values(),
            default => $photos,
        };
    }

    /**
     * @return list<array{slug: string, title: string, photos: list<array{src: string, alt: string, width: int, height: int}>}>
     */
    private function galleries(): array
    {
        return [
            [
                'slug' => 'manna-gold-premium-roadshow',
                'title' => 'Manna Gold Premium Roadshow',
                'photos' => $this->roadshowPhotos(),
            ],
        ];
    }

    /**
     * @return list<array{src: string, alt: string, width: int, height: int}>
     */
    private function roadshowPhotos(): array
    {
        return [
            [
                'src' => 'images/media-1.jpg',
                'alt' => 'People holding Manna maize meal bags beside the roadshow truck',
                'width' => 1440,
                'height' => 808,
            ],
            [
                'src' => 'images/media-2.jpg',
                'alt' => 'Staff speaking with visitors at the roadshow truck',
                'width' => 1440,
                'height' => 808,
            ],
            [
                'src' => 'images/media-3.jpg',
                'alt' => 'Roadshow team dancing beside the Manna Premium truck',
                'width' => 1440,
                'height' => 808,
            ],
            [
                'src' => 'images/media-4.jpg',
                'alt' => 'Staff and a shopkeeper outside a shop with Manna flour packs',
                'width' => 1440,
                'height' => 808,
            ],
            [
                'src' => 'images/media-5.jpg',
                'alt' => 'Staff showing a Manna apron outside a shop',
                'width' => 1440,
                'height' => 808,
            ],
            [
                'src' => 'images/media-6.jpg',
                'alt' => 'Two people holding Manna Premium bags in front of the roadshow truck',
                'width' => 808,
                'height' => 1440,
            ],
            [
                'src' => 'images/media-7.jpg',
                'alt' => 'Dancers performing in front of the Manna roadshow truck',
                'width' => 1440,
                'height' => 808,
            ],
            [
                'src' => 'images/media-8.jpg',
                'alt' => 'Manna distributor container with flour bags and a Karibu Nyumbani sign',
                'width' => 1024,
                'height' => 768,
            ],
            [
                'src' => 'images/media-9.jpg',
                'alt' => 'Side of the Manna Nyumbani distributor container with flour bags on the shelves',
                'width' => 1024,
                'height' => 768,
            ],
        ];
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function outlets(): View
    {
        return view('pages.outlets');
    }

    public function vacancies(): View
    {
        return view('pages.vacancies');
    }

    public function privacy(): View
    {
        return view('pages.privacy');
    }

    public function terms(): View
    {
        return view('pages.terms');
    }
}
