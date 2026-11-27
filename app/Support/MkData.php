<?php

namespace App\Support;

/**
 * Canonical mock data for the marketplace — mirrors marketplace/react src/data
 * (mock.ts + query.ts + lib/format.ts). Stores own products; orders group their
 * items by store; payouts and commission are computed per seller.
 *
 * The fully-resolved arrays are serialized into the page (window.MK) so the
 * Alpine stores (cart / shop) read the same catalog client-side, and the multi
 * store cart/orders/payouts/metrics logic lives in window.mkHelpers (JS).
 */
class MkData
{
    private static array $cache = [];

    // ── Image helpers — Curated Unsplash sets (IDs verificados). Determinístico. ──────────────────────────

    /** produtos variados: eletrônicos, moda, acessórios, casa */
    private const IMG_PRODUCTS = [
        '1523275335684-37898b6baf30', '1491553895911-0055eca6402d', '1542291026-7eec264c27ff',
        '1585386959984-a4155224a1ad', '1560769629-975ec94e6a86', '1608231387042-66d1773070a5',
        '1441986300917-64674bd600d8', '1526170375885-4d8ecf77b99f', '1572635196237-14b3f281503f',
        '1503341504253-dff4815485f1', '1504204267155-aaad8e81290d',
    ];
    private const IMG_PEOPLE = [
        '1500648767791-00dcc994a43e', '1494790108377-be9c29b29330', '1507003211169-0a1dd7228f2d',
        '1438761681033-6461ffad8d80', '1633332755192-727a05c4013d', '1573496359142-b8d87734a5a2',
    ];

    private static function imgHash(string $s): int
    {
        $h = 0;
        for ($k = 0; $k < strlen($s); $k++) {
            $h = ($h * 31 + ord($s[$k])) & 0xFFFFFFFF;
        }
        return $h;
    }

    private static function unsplash(string $id, int $w, int $h): string
    {
        return "https://images.unsplash.com/photo-{$id}?w={$w}&h={$h}&fit=crop&q=70&auto=format";
    }

    public static function storeLogo(string $slug): string
    {
        $ids = self::IMG_PEOPLE;
        return self::unsplash($ids[self::imgHash("mklogo-{$slug}") % count($ids)], 160, 160);
    }

    public static function storeBanner(string $slug): string
    {
        $ids = self::IMG_PRODUCTS;
        return self::unsplash($ids[self::imgHash("mkbanner-{$slug}") % count($ids)], 1200, 360);
    }

    /** @return list<string> */
    public static function productImages(string $seed, int $count = 4): array
    {
        $ids = self::IMG_PRODUCTS;
        $out = [];
        for ($i = 0; $i < $count; $i++) {
            $out[] = self::unsplash($ids[self::imgHash("{$seed}-{$i}") % count($ids)], 800, 800);
        }
        return $out;
    }

    public static function avatar(string $seed): string
    {
        $ids = self::IMG_PEOPLE;
        return self::unsplash($ids[self::imgHash("mkuser-{$seed}") % count($ids)], 80, 80);
    }

    // ── Categories ──────────────────────────────────────────────────────────
    /** @return list<array<string,mixed>> */
    public static function categories(): array
    {
        return [
            ['id' => 1, 'slug' => 'eletronicos', 'name' => 'Eletrônicos', 'icon' => 'zap'],
            ['id' => 2, 'slug' => 'moda', 'name' => 'Moda', 'icon' => 'shopping-bag'],
            ['id' => 3, 'slug' => 'casa', 'name' => 'Casa & Decoração', 'icon' => 'store'],
            ['id' => 4, 'slug' => 'beleza', 'name' => 'Beleza', 'icon' => 'star'],
            ['id' => 5, 'slug' => 'esportes', 'name' => 'Esportes', 'icon' => 'activity'],
            ['id' => 6, 'slug' => 'livros', 'name' => 'Livros', 'icon' => 'file-text'],
            ['id' => 7, 'slug' => 'brinquedos', 'name' => 'Brinquedos', 'icon' => 'package'],
            ['id' => 8, 'slug' => 'pet', 'name' => 'Pet Shop', 'icon' => 'heart'],
        ];
    }

    public static function findCategory(string $slug): ?array
    {
        foreach (self::categories() as $c) {
            if ($c['slug'] === $slug) {
                return $c;
            }
        }
        return null;
    }

    public static function categoryName(int $id): string
    {
        foreach (self::categories() as $c) {
            if ($c['id'] === $id) {
                return $c['name'];
            }
        }
        return '—';
    }

    // ── Stores / sellers ────────────────────────────────────────────────────
    /** @return list<array{slug:string,name:string,owner:string,tagline:string,location:string,rating:float,status:string,commission:int}> */
    private static function storeSeeds(): array
    {
        return [
            ['slug' => 'techno-hub', 'name' => 'TechnoHub', 'owner' => 'Rafael Lima', 'tagline' => 'Gadgets e eletrônicos premium', 'location' => 'São Paulo, SP', 'rating' => 4.8, 'status' => 'ativo', 'commission' => 12],
            ['slug' => 'moda-viva', 'name' => 'Moda Viva', 'owner' => 'Camila Souza', 'tagline' => 'Tendências que vestem você', 'location' => 'Rio de Janeiro, RJ', 'rating' => 4.6, 'status' => 'ativo', 'commission' => 15],
            ['slug' => 'casa-bela', 'name' => 'Casa Bela', 'owner' => 'Patrícia Gomes', 'tagline' => 'Decoração para todos os cantos', 'location' => 'Belo Horizonte, MG', 'rating' => 4.7, 'status' => 'ativo', 'commission' => 14],
            ['slug' => 'glow-beauty', 'name' => 'Glow Beauty', 'owner' => 'Larissa Nunes', 'tagline' => 'Beleza que brilha', 'location' => 'Curitiba, PR', 'rating' => 4.9, 'status' => 'ativo', 'commission' => 18],
            ['slug' => 'pro-sport', 'name' => 'Pro Sport', 'owner' => 'Diego Martins', 'tagline' => 'Equipamentos para atletas', 'location' => 'Porto Alegre, RS', 'rating' => 4.5, 'status' => 'ativo', 'commission' => 13],
            ['slug' => 'livraria-saber', 'name' => 'Livraria Saber', 'owner' => 'Bruno Carvalho', 'tagline' => 'Histórias para todas as idades', 'location' => 'Salvador, BA', 'rating' => 4.8, 'status' => 'ativo', 'commission' => 10],
            ['slug' => 'mundo-kids', 'name' => 'Mundo Kids', 'owner' => 'Fernanda Reis', 'tagline' => 'Diversão garantida', 'location' => 'Recife, PE', 'rating' => 4.4, 'status' => 'ativo', 'commission' => 16],
            ['slug' => 'amigo-pet', 'name' => 'Amigo Pet', 'owner' => 'Gustavo Pereira', 'tagline' => 'Tudo para seu melhor amigo', 'location' => 'Fortaleza, CE', 'rating' => 4.7, 'status' => 'ativo', 'commission' => 14],
            ['slug' => 'nova-loja', 'name' => 'Nova Loja', 'owner' => 'Helena Castro', 'tagline' => 'Aguardando aprovação', 'location' => 'Campinas, SP', 'rating' => 0, 'status' => 'pendente', 'commission' => 15],
            ['slug' => 'gadget-express', 'name' => 'Gadget Express', 'owner' => 'Marcos Antunes', 'tagline' => 'Conta suspensa por análise', 'location' => 'Brasília, DF', 'rating' => 3.9, 'status' => 'suspenso', 'commission' => 15],
        ];
    }

    /** @return list<array<string,mixed>> */
    public static function stores(): array
    {
        return self::build()['stores'];
    }

    public static function findStore(string $slug): ?array
    {
        foreach (self::stores() as $s) {
            if ($s['slug'] === $slug) {
                return $s;
            }
        }
        return null;
    }

    public static function storeById(int $id): ?array
    {
        foreach (self::stores() as $s) {
            if ($s['id'] === $id) {
                return $s;
            }
        }
        return null;
    }

    public static function storeName(int $id): string
    {
        $s = self::storeById($id);
        return $s['name'] ?? '—';
    }

    // ── Product seeds ─────────────────────────────────────────────────────────
    /** @return list<array{name:string,storeSlug:string,categorySlug:string,price:float,priceOld?:float}> */
    private static function productSeeds(): array
    {
        return [
            // TechnoHub — eletronicos
            ['name' => 'Fone Bluetooth NoiseX', 'storeSlug' => 'techno-hub', 'categorySlug' => 'eletronicos', 'price' => 349.9, 'priceOld' => 449.9],
            ['name' => 'Smartwatch Pulse 5', 'storeSlug' => 'techno-hub', 'categorySlug' => 'eletronicos', 'price' => 799],
            ['name' => 'Caixa de Som Vibe 360', 'storeSlug' => 'techno-hub', 'categorySlug' => 'eletronicos', 'price' => 259.9],
            ['name' => 'Carregador Turbo 65W', 'storeSlug' => 'techno-hub', 'categorySlug' => 'eletronicos', 'price' => 129.9, 'priceOld' => 159.9],
            ['name' => 'Webcam Ultra HD Pro', 'storeSlug' => 'techno-hub', 'categorySlug' => 'eletronicos', 'price' => 399],
            ['name' => 'Teclado Mecânico RGB', 'storeSlug' => 'techno-hub', 'categorySlug' => 'eletronicos', 'price' => 489.9],
            ['name' => 'Mouse Gamer Precision', 'storeSlug' => 'techno-hub', 'categorySlug' => 'eletronicos', 'price' => 219.9],
            // Moda Viva — moda
            ['name' => 'Jaqueta Jeans Urban', 'storeSlug' => 'moda-viva', 'categorySlug' => 'moda', 'price' => 229.9, 'priceOld' => 299.9],
            ['name' => 'Tênis Casual Stride', 'storeSlug' => 'moda-viva', 'categorySlug' => 'moda', 'price' => 319.9],
            ['name' => 'Camiseta Premium Cotton', 'storeSlug' => 'moda-viva', 'categorySlug' => 'moda', 'price' => 89.9],
            ['name' => 'Bolsa Tote Minimal', 'storeSlug' => 'moda-viva', 'categorySlug' => 'moda', 'price' => 199.9],
            ['name' => 'Óculos de Sol Aurora', 'storeSlug' => 'moda-viva', 'categorySlug' => 'moda', 'price' => 159.9, 'priceOld' => 219.9],
            ['name' => 'Relógio Clássico Steel', 'storeSlug' => 'moda-viva', 'categorySlug' => 'moda', 'price' => 449],
            // Casa Bela — casa
            ['name' => 'Luminária de Mesa Nórdica', 'storeSlug' => 'casa-bela', 'categorySlug' => 'casa', 'price' => 179.9],
            ['name' => 'Jogo de Panelas Inox 5pç', 'storeSlug' => 'casa-bela', 'categorySlug' => 'casa', 'price' => 539.9, 'priceOld' => 699.9],
            ['name' => 'Almofada Decorativa Soft', 'storeSlug' => 'casa-bela', 'categorySlug' => 'casa', 'price' => 69.9],
            ['name' => 'Tapete Geométrico 1,5m', 'storeSlug' => 'casa-bela', 'categorySlug' => 'casa', 'price' => 289.9],
            ['name' => 'Vaso Cerâmico Artesanal', 'storeSlug' => 'casa-bela', 'categorySlug' => 'casa', 'price' => 119.9],
            ['name' => 'Cortina Blackout Premium', 'storeSlug' => 'casa-bela', 'categorySlug' => 'casa', 'price' => 249.9],
            // Glow Beauty — beleza
            ['name' => 'Sérum Vitamina C 30ml', 'storeSlug' => 'glow-beauty', 'categorySlug' => 'beleza', 'price' => 149.9],
            ['name' => 'Kit Skincare Completo', 'storeSlug' => 'glow-beauty', 'categorySlug' => 'beleza', 'price' => 329.9, 'priceOld' => 429.9],
            ['name' => 'Batom Matte Long-Lasting', 'storeSlug' => 'glow-beauty', 'categorySlug' => 'beleza', 'price' => 59.9],
            ['name' => 'Paleta de Sombras Sunset', 'storeSlug' => 'glow-beauty', 'categorySlug' => 'beleza', 'price' => 129.9],
            ['name' => 'Secador Íon Pro 2200W', 'storeSlug' => 'glow-beauty', 'categorySlug' => 'beleza', 'price' => 379.9],
            // Pro Sport — esportes
            ['name' => 'Tênis de Corrida AeroRun', 'storeSlug' => 'pro-sport', 'categorySlug' => 'esportes', 'price' => 459.9, 'priceOld' => 559.9],
            ['name' => 'Kit Halteres Ajustáveis', 'storeSlug' => 'pro-sport', 'categorySlug' => 'esportes', 'price' => 699],
            ['name' => 'Bola de Futebol Match', 'storeSlug' => 'pro-sport', 'categorySlug' => 'esportes', 'price' => 149.9],
            ['name' => 'Garrafa Térmica 1L', 'storeSlug' => 'pro-sport', 'categorySlug' => 'esportes', 'price' => 89.9],
            ['name' => 'Tapete de Yoga Eco', 'storeSlug' => 'pro-sport', 'categorySlug' => 'esportes', 'price' => 119.9],
            ['name' => 'Mochila Esportiva Trail', 'storeSlug' => 'pro-sport', 'categorySlug' => 'esportes', 'price' => 219.9],
            // Livraria Saber — livros
            ['name' => 'O Jardim Secreto da Mente', 'storeSlug' => 'livraria-saber', 'categorySlug' => 'livros', 'price' => 64.9],
            ['name' => 'Algoritmos para Curiosos', 'storeSlug' => 'livraria-saber', 'categorySlug' => 'livros', 'price' => 89.9],
            ['name' => 'Box Trilogia Fantasia', 'storeSlug' => 'livraria-saber', 'categorySlug' => 'livros', 'price' => 149.9, 'priceOld' => 199.9],
            ['name' => 'Histórias da Meia-Noite', 'storeSlug' => 'livraria-saber', 'categorySlug' => 'livros', 'price' => 49.9],
            ['name' => 'Cozinha Sem Fronteiras', 'storeSlug' => 'livraria-saber', 'categorySlug' => 'livros', 'price' => 99.9],
            // Mundo Kids — brinquedos
            ['name' => 'Blocos de Montar 500pç', 'storeSlug' => 'mundo-kids', 'categorySlug' => 'brinquedos', 'price' => 199.9],
            ['name' => 'Quebra-Cabeça 1000pç', 'storeSlug' => 'mundo-kids', 'categorySlug' => 'brinquedos', 'price' => 79.9],
            ['name' => 'Carrinho Controle Remoto', 'storeSlug' => 'mundo-kids', 'categorySlug' => 'brinquedos', 'price' => 159.9, 'priceOld' => 199.9],
            ['name' => 'Pelúcia Urso Gigante', 'storeSlug' => 'mundo-kids', 'categorySlug' => 'brinquedos', 'price' => 129.9],
            ['name' => 'Jogo de Tabuleiro Aventura', 'storeSlug' => 'mundo-kids', 'categorySlug' => 'brinquedos', 'price' => 109.9],
            // Amigo Pet — pet
            ['name' => 'Ração Premium Cães 10kg', 'storeSlug' => 'amigo-pet', 'categorySlug' => 'pet', 'price' => 189.9],
            ['name' => 'Caminha Pet Confort', 'storeSlug' => 'amigo-pet', 'categorySlug' => 'pet', 'price' => 149.9],
            ['name' => 'Kit Brinquedos para Gatos', 'storeSlug' => 'amigo-pet', 'categorySlug' => 'pet', 'price' => 69.9],
            ['name' => 'Coleira Ajustável LED', 'storeSlug' => 'amigo-pet', 'categorySlug' => 'pet', 'price' => 49.9],
            ['name' => 'Arranhador Torre 3 Andares', 'storeSlug' => 'amigo-pet', 'categorySlug' => 'pet', 'price' => 239.9, 'priceOld' => 289.9],
            // Cross-category extras to enrich filters
            ['name' => 'Tablet Slim 10"', 'storeSlug' => 'techno-hub', 'categorySlug' => 'eletronicos', 'price' => 1299, 'priceOld' => 1499],
            ['name' => 'Vestido Floral Verão', 'storeSlug' => 'moda-viva', 'categorySlug' => 'moda', 'price' => 179.9],
            ['name' => 'Difusor de Aromas Smart', 'storeSlug' => 'casa-bela', 'categorySlug' => 'casa', 'price' => 159.9],
            ['name' => 'Esteira de Treino Fold', 'storeSlug' => 'pro-sport', 'categorySlug' => 'esportes', 'price' => 1899, 'priceOld' => 2199],
            ['name' => 'Perfume Floral Essence', 'storeSlug' => 'glow-beauty', 'categorySlug' => 'beleza', 'price' => 219.9],
        ];
    }

    public static function slugify(string $s): string
    {
        $s = mb_strtolower($s, 'UTF-8');
        // strip accents (decompose then drop combining marks; fall back to iconv)
        if (class_exists(\Normalizer::class)) {
            $decomposed = \Normalizer::normalize($s, \Normalizer::FORM_D);
            if ($decomposed !== false) {
                $s = preg_replace('/\p{Mn}/u', '', $decomposed);
            }
        } else {
            $converted = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s);
            if ($converted !== false) {
                $s = $converted;
            }
        }
        $s = preg_replace('/[^a-z0-9]+/', '-', $s);
        $s = preg_replace('/(^-|-$)/', '', $s);
        return $s;
    }

    // ── Build everything once (stores + products + orders + reviews + payouts) ─
    /** @return array<string,mixed> */
    public static function build(): array
    {
        if (!empty(self::$cache)) {
            return self::$cache;
        }

        // Stores
        $stores = [];
        foreach (self::storeSeeds() as $i => $s) {
            $reviewsCount = $s['status'] === 'ativo' ? 40 + $i * 17 : ($s['status'] === 'suspenso' ? 22 : 0);
            $stores[] = [
                'id' => $i + 1,
                'slug' => $s['slug'],
                'name' => $s['name'],
                'owner' => $s['owner'],
                'email' => str_replace('-', '.', $s['slug']) . '@market.com',
                'logo' => self::storeLogo($s['slug']),
                'banner' => self::storeBanner($s['slug']),
                'tagline' => $s['tagline'],
                'description' => "{$s['name']} é uma loja parceira do marketplace, oferecendo produtos selecionados com atendimento dedicado e envio rápido para todo o Brasil.",
                'location' => $s['location'],
                'rating' => $s['rating'],
                'reviewsCount' => $reviewsCount,
                'productCount' => 0,
                'sales' => 0,
                'status' => $s['status'],
                'commission' => $s['commission'],
                'joinedAt' => sprintf('2024-%02d-%02d', ($i % 12) + 1, ($i % 27) + 1),
            ];
        }

        $storeBySlug = [];
        foreach ($stores as $idx => $s) {
            $storeBySlug[$s['slug']] = $idx;
        }
        $catBySlug = [];
        foreach (self::categories() as $c) {
            $catBySlug[$c['slug']] = $c;
        }

        // Products
        $products = [];
        foreach (self::productSeeds() as $i => $p) {
            $store = $stores[$storeBySlug[$p['storeSlug']]];
            $category = $catBySlug[$p['categorySlug']];
            $slug = self::slugify($p['name']);
            $rating = round(4 + (($i * 7) % 11) / 10, 1);
            $products[] = [
                'id' => $i + 1,
                'slug' => $slug,
                'name' => $p['name'],
                'description' => "{$p['name']} — produto vendido por {$store['name']}. Qualidade garantida, com nota fiscal e envio para todo o Brasil. Aproveite as condições especiais do marketplace.",
                'storeId' => $store['id'],
                'categoryId' => $category['id'],
                'price' => $p['price'],
                'priceOld' => $p['priceOld'] ?? null,
                'stock' => 5 + (($i * 13) % 60),
                'photo' => $slug,
                'rating' => $rating,
                'reviewsCount' => 8 + (($i * 5) % 40),
                'sales' => 20 + (($i * 37) % 480),
                'isNew' => $i % 9 === 0,
                'featured' => $i % 4 === 0,
            ];
        }

        // Backfill store counters
        foreach ($stores as $idx => $store) {
            $owned = array_filter($products, fn ($p) => $p['storeId'] === $store['id']);
            $stores[$idx]['productCount'] = count($owned);
            $stores[$idx]['sales'] = array_sum(array_map(fn ($p) => $p['sales'], $owned));
        }

        // Orders
        $buyers = [
            'Ana Beatriz', 'Carlos Eduardo', 'Mariana Lopes', 'João Pedro', 'Beatriz Rocha',
            'Lucas Almeida', 'Sofia Mendes', 'Pedro Henrique', 'Júlia Ferreira', 'Thiago Barros',
            'Letícia Cardoso', 'Rodrigo Dias', 'Carolina Pinto', 'Felipe Moraes', 'Isabela Cruz',
        ];
        $orderStatuses = ['pago', 'enviado', 'entregue'];

        $commissionByStore = [];
        foreach ($stores as $s) {
            $commissionByStore[$s['id']] = $s['commission'] / 100;
        }

        $sellable = array_values(array_filter($products, function ($p) use ($stores) {
            foreach ($stores as $s) {
                if ($s['id'] === $p['storeId']) {
                    return $s['status'] === 'ativo';
                }
            }
            return false;
        }));
        $sellableCount = count($sellable);

        $orders = [];
        for ($i = 0; $i < 30; $i++) {
            $itemCount = 1 + (($i * 3) % 3);
            $items = [];
            for ($j = 0; $j < $itemCount; $j++) {
                $product = $sellable[($i * 5 + $j * 11) % $sellableCount];
                $qty = 1 + (($i + $j) % 3);
                $items[] = [
                    'productId' => $product['id'],
                    'storeId' => $product['storeId'],
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'qty' => $qty,
                    'photo' => $product['photo'],
                ];
            }
            $total = 0;
            $commission = 0;
            $storeIds = [];
            foreach ($items as $it) {
                $line = $it['price'] * $it['qty'];
                $total += $line;
                $commission += $line * ($commissionByStore[$it['storeId']] ?? 0.15);
                if (!in_array($it['storeId'], $storeIds, true)) {
                    $storeIds[] = $it['storeId'];
                }
            }
            $day = (($i * 7) % 27) + 1;
            $month = (($i * 3) % 5) + 1;
            $orders[] = [
                'id' => 'MK-' . str_pad((string) (2400 + $i), 4, '0', STR_PAD_LEFT),
                'buyer' => $buyers[$i % count($buyers)],
                'buyerEmail' => self::slugify($buyers[$i % count($buyers)]) . '@email.com',
                'items' => $items,
                'storeIds' => $storeIds,
                'total' => round($total, 2),
                'commission' => round($commission, 2),
                'payout' => round($total - $commission, 2),
                'status' => $orderStatuses[$i % count($orderStatuses)],
                'date' => sprintf('2025-%02d-%02d', $month, $day),
            ];
        }

        // Reviews
        $reviewTexts = [
            'Produto excelente, chegou antes do prazo!',
            'Qualidade muito boa, recomendo a loja.',
            'Atendeu minhas expectativas, voltarei a comprar.',
            'Bom custo-benefício, embalagem caprichada.',
            'Entrega rápida e produto conforme descrito.',
            'Gostei bastante, só achei o frete um pouco caro.',
            'Superou as expectativas, nota máxima!',
            'Produto ok, mas demorou um pouco para chegar.',
        ];
        $reviews = [];
        $productCount = count($products);
        for ($i = 0; $i < 40; $i++) {
            $product = $products[($i * 7) % $productCount];
            $rating = 3 + (($i * 3) % 3);
            $reviews[] = [
                'id' => $i + 1,
                'productId' => $product['id'],
                'storeId' => $product['storeId'],
                'author' => $buyers[$i % count($buyers)],
                'rating' => $rating,
                'comment' => $reviewTexts[$i % count($reviewTexts)],
                'date' => sprintf('2025-0%d-%02d', ($i % 5) + 1, (($i * 5) % 27) + 1),
                'reply' => $i % 4 === 0 ? 'Obrigado pela avaliação! Ficamos felizes que tenha gostado. 💙' : null,
            ];
        }

        // Payouts — aggregated per active seller
        $payouts = [];
        $activeStores = array_values(array_filter($stores, fn ($s) => $s['status'] === 'ativo'));
        foreach ($activeStores as $i => $store) {
            $sales = 0;
            $commission = 0;
            foreach ($orders as $order) {
                foreach ($order['items'] as $it) {
                    if ($it['storeId'] === $store['id']) {
                        $line = $it['price'] * $it['qty'];
                        $sales += $line;
                        $commission += $line * ($store['commission'] / 100);
                    }
                }
            }
            $amount = $sales - $commission;
            $payouts[] = [
                'id' => 'PO-' . str_pad((string) (100 + $i), 3, '0', STR_PAD_LEFT),
                'storeId' => $store['id'],
                'sales' => round($sales, 2),
                'commission' => round($commission, 2),
                'amount' => round($amount, 2),
                'status' => $i % 3 === 0 ? 'pago' : 'pendente',
                'period' => '2025-05',
                'date' => sprintf('2025-05-%02d', ($i % 27) + 1),
            ];
        }

        return self::$cache = [
            'stores' => $stores,
            'products' => $products,
            'orders' => $orders,
            'reviews' => $reviews,
            'payouts' => $payouts,
        ];
    }

    /** @return list<array<string,mixed>> */
    public static function products(): array
    {
        return self::build()['products'];
    }

    /** @return list<array<string,mixed>> */
    public static function orders(): array
    {
        return self::build()['orders'];
    }

    /** @return list<array<string,mixed>> */
    public static function reviews(): array
    {
        return self::build()['reviews'];
    }

    /** @return list<array<string,mixed>> */
    public static function payouts(): array
    {
        return self::build()['payouts'];
    }

    public static function findProduct(string $slug): ?array
    {
        foreach (self::products() as $p) {
            if ($p['slug'] === $slug) {
                return $p;
            }
        }
        return null;
    }

    /** @return list<array<string,mixed>> products of a store */
    public static function productsByStore(int $storeId): array
    {
        return array_values(array_filter(self::products(), fn ($p) => $p['storeId'] === $storeId));
    }

    /** Related products: same category, different product, capped. */
    public static function related(array $product, int $limit = 4): array
    {
        $out = [];
        foreach (self::products() as $p) {
            if ($p['id'] !== $product['id'] && $p['categoryId'] === $product['categoryId']) {
                $out[] = $p;
                if (count($out) >= $limit) {
                    break;
                }
            }
        }
        return $out;
    }

    /** @return list<array<string,mixed>> */
    public static function featuredProducts(int $limit = 8): array
    {
        return array_slice(array_values(array_filter(self::products(), fn ($p) => $p['featured'])), 0, $limit);
    }

    /** @return list<array<string,mixed>> active stores sorted by rating */
    public static function featuredStores(int $limit = 6): array
    {
        $active = array_values(array_filter(self::stores(), fn ($s) => $s['status'] === 'ativo'));
        usort($active, fn ($a, $b) => $b['rating'] <=> $a['rating']);
        return array_slice($active, 0, $limit);
    }

    /** @return array{min:int,max:int} */
    public static function priceBounds(): array
    {
        $prices = array_map(fn ($p) => $p['price'], self::products());
        return ['min' => (int) floor(min($prices)), 'max' => (int) ceil(max($prices))];
    }

    // ── Dashboard period series (mirrors SALES_SERIES) ──────────────────────
    /** @return array<string,mixed> */
    public static function salesSeries(): array
    {
        return [
            'categories' => ['Nov', 'Dez', 'Jan', 'Fev', 'Mar', 'Abr', 'Mai'],
            'sales' => [42000, 51000, 47800, 58200, 63400, 71000, 78600],
            'commission' => [5880, 7140, 6692, 8148, 8876, 9940, 11004],
            'orders' => [128, 156, 142, 178, 194, 221, 248],
        ];
    }
}
