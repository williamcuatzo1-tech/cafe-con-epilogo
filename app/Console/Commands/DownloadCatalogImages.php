<?php

namespace App\Console\Commands;

use App\Models\Book;
use App\Models\Coffee;
use App\Models\Promotion;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class DownloadCatalogImages extends Command
{
    protected $signature = 'catalogo:imagenes {--forzar : Reemplaza también las imágenes que ya existen}';

    protected $description = 'Descarga imágenes de ejemplo para libros, cafés, promociones y eventos sin imagen';

    private const UA = 'CafeConEpilogo/1.0 (demo local; Laravel)';

    public function handle(): int
    {
        $force = (bool) $this->option('forzar');

        $this->info('Libros (portadas de Open Library)...');
        foreach (Book::all() as $book) {
            if ($book->image && ! $force) {
                $this->line("  - {$book->title}: ya tiene imagen");
                continue;
            }
            $url = $this->openLibraryCover($book->title, $book->author)
                ?? $this->commonsImage('old books', 800);
            $this->saveImage($book, $url, "books/demo-{$book->id}.jpg", $book->title);
        }

        $this->info('Cafés (Wikimedia Commons)...');
        foreach (Coffee::all() as $coffee) {
            if ($coffee->image && ! $force) {
                $this->line("  - {$coffee->name}: ya tiene imagen");
                continue;
            }
            $n = mb_strtolower($coffee->name);
            $query = match (true) {
                str_contains($n, 'latte')     => 'caffe latte',
                str_contains($n, 'capuch'),
                str_contains($n, 'cappucc')   => 'cappuccino',
                str_contains($n, 'espresso')  => 'espresso coffee cup',
                str_contains($n, 'olla')      => 'cafe de olla',
                str_contains($n, 'americano') => 'caffe americano',
                default                       => 'cup of coffee',
            };
            $this->saveImage($coffee, $this->commonsImage($query, 900), "coffees/demo-{$coffee->id}.jpg", $coffee->name);
        }

        $this->info('Promociones y eventos (Wikimedia Commons)...');
        foreach (Promotion::all() as $promo) {
            if ($promo->image && ! $force) {
                $this->line("  - {$promo->title}: ya tiene imagen");
                continue;
            }
            $t = mb_strtolower($promo->title);
            $query = match (true) {
                str_contains($t, 'olla')        => 'cafe de olla',
                str_contains($t, 'libro')       => 'coffee and book',
                str_contains($t, 'cata')        => 'coffee cupping',
                str_contains($t, 'lectura')     => 'reading room books',
                str_contains($t, 'intercambio') => 'bookshelf books',
                str_contains($t, 'men')         => 'roasted coffee beans',
                $promo->type === 'evento'       => 'bookstore interior',
                default                         => 'coffee shop',
            };
            $this->saveImage($promo, $this->commonsImage($query, 1600), "promotions/demo-{$promo->id}.jpg", $promo->title);
        }

        $this->newLine();
        $this->info('Listo. Recarga el catálogo para ver las imágenes.');

        return self::SUCCESS;
    }

    private function openLibraryCover(string $title, string $author): ?string
    {
        try {
            $res = Http::timeout(20)->withHeaders(['User-Agent' => self::UA])->get('https://openlibrary.org/search.json', [
                'title' => $title, 'author' => $author, 'limit' => 5, 'fields' => 'cover_i',
            ]);
            $cover = collect($res->json('docs', []))->pluck('cover_i')->filter()->first();

            return $cover ? "https://covers.openlibrary.org/b/id/{$cover}-L.jpg" : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function commonsImage(string $query, int $width): ?string
    {
        try {
            $res = Http::timeout(25)->withHeaders(['User-Agent' => self::UA])->get('https://commons.wikimedia.org/w/api.php', [
                'action'       => 'query',
                'format'       => 'json',
                'generator'    => 'search',
                'gsrsearch'    => $query . ' filetype:bitmap',
                'gsrnamespace' => 6,
                'gsrlimit'     => 15,
                'prop'         => 'imageinfo',
                'iiprop'       => 'url|size|mime',
                'iiurlwidth'   => $width,
            ]);

            $pages = collect($res->json('query.pages', []))->sortBy('index');

            foreach ($pages as $page) {
                $info = $page['imageinfo'][0] ?? null;
                if (! $info || ! in_array($info['mime'] ?? '', ['image/jpeg', 'image/png'])) {
                    continue;
                }
                if (($info['width'] ?? 0) < 700 || ($info['width'] ?? 0) < ($info['height'] ?? 0) * 0.9) {
                    continue; // evita imágenes pequeñas o muy verticales
                }

                return $info['thumburl'] ?? $info['url'];
            }
        } catch (\Throwable $e) {
            $this->warn("    (búsqueda '{$query}' falló: {$e->getMessage()})");
        }

        return null;
    }

    private function saveImage($model, ?string $url, string $path, string $label): void
    {
        if (! $url) {
            $this->warn("  x {$label}: no se encontró imagen");
            return;
        }

        try {
            $res = Http::timeout(40)->withHeaders(['User-Agent' => self::UA])->get($url);
            $type = (string) $res->header('Content-Type');

            if (! $res->successful() || ! str_starts_with($type, 'image/')) {
                $this->warn("  x {$label}: no se pudo descargar (HTTP {$res->status()}, {$type})");
                return;
            }

            Storage::disk('public')->put($path, $res->body());
            $model->update(['image' => $path]);
            $this->line("  ok {$label}");
        } catch (\Throwable $e) {
            $this->warn("  x {$label}: {$e->getMessage()}");
        }
    }
}