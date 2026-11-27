# Marketplace / Laravel

[Read in English](./README.md)

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](./LICENSE) ![Free](https://img.shields.io/badge/price-free-brightgreen)

Marketplace multi-vendedor em Laravel 11 + Tailwind: site público (produtos de várias lojas, página da loja, carrinho agrupado por loja) e painel do vendedor/admin com dashboard (vendas, comissões, repasses), produtos, pedidos, vendedores (aprovar/comissão), repasses e avaliações. i18n pt-BR/en/es, PWA, dark mode.

## Destaques

- Produtos de várias lojas + página da loja
- Carrinho agrupado por loja
- Vendedores: aprovar, suspender, comissão
- Dashboard: vendas, comissões e repasses
- i18n pt-BR/en/es, PWA, dark mode

## Telas em destaque

- Produtos: Multi-loja e filtros
- Loja: Vitrine do vendedor
- Pedidos: Status e repasses
- Dashboard: Vendas e comissões

## Stack

- Laravel 11
- PHP 8.2+
- Blade
- Alpine.js
- Tailwind CSS v4
- ApexCharts
- Vite

## Requisitos

- PHP 8.2 ou mais novo, com Composer
- Node.js 20 ou mais novo, com npm

## Como rodar

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build
php artisan serve
```

Não precisa de banco de dados: os dados de exemplo ficam em classes PHP e o login é simulado por middleware.

Durante o desenvolvimento, use `npm run dev` no lugar de `npm run build` para ter hot reload dos assets.

Conta de demonstração:

- `vendedor@market.com` / `demo123`

## Estrutura do projeto

```
app/
├── Http/  Controllers, Middleware
├── Models/
├── Providers/
├── Support/
resources/  css/, js/, views/
routes/  console.php, web.php
```

## Outras tecnologias

Este template também existe em outras 4 tecnologias, com as mesmas telas e a mesma identidade visual. Todas são gratuitas:

- React 19: https://github.com/danilo62x/marketplace-react
- Vue 3: https://github.com/danilo62x/marketplace-vue3
- Angular 19: https://github.com/danilo62x/marketplace-angular
- HTML estático: https://github.com/danilo62x/marketplace-html

Mais templates gratuitos (painéis admin, sistemas por segmento e apps Flutter): https://github.com/danilo62x?tab=repositories

## Licença

[MIT](./LICENSE), copyright 2026 Danilo Quinelato.
