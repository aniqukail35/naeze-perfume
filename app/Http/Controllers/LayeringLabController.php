<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class LayeringLabController extends Controller
{
    /**
     * Olfactory note metadata for NAEZE signature extraits (with safe fallback for new scents).
     */
    private function getScentMetadata(Product $product): array
    {
        $catalog = [
            'ace' => [
                'intensity' => 'Balanced',
                'top'       => ['Calabrian Bergamot', 'Crisp Green Apple'],
                'heart'     => ['Silver Birch', 'Mineral Sage'],
                'base'      => ['White Cedar', 'Clean Skin Musk'],
            ],
            'blush' => [
                'intensity' => 'Airy',
                'top'       => ['White Pear', 'Pink Peony'],
                'heart'     => ['Damask Rose Petals', 'Soft Iris'],
                'base'      => ['Cashmere Musk', 'Blonde Woods'],
            ],
            'eclara' => [
                'intensity' => 'Airy',
                'top'       => ['Sicilian Lemon Zest', 'White Tea'],
                'heart'     => ['Orange Flower', 'Jasmine Tea'],
                'base'      => ['Luminous Amber', 'Vetiver Root'],
            ],
            'phantom' => [
                'intensity' => 'Intense',
                'top'       => ['Black Peppercorn', 'Smoked Bergamot'],
                'heart'     => ['Incense Smoke', 'Roasted Cypress'],
                'base'      => ['Dark Oud', 'Charred Guaiac Wood'],
            ],
            'femme paradox' => [
                'intensity' => 'Balanced',
                'top'       => ['Bitter Neroli', 'Blackcurrant Bud'],
                'heart'     => ['Jasmine Sambac', 'Saffron Thread'],
                'base'      => ['Bourbon Vanilla', 'Sandalwood Milk'],
            ],
            'reign' => [
                'intensity' => 'Intense',
                'top'       => ['Warm Cardamom', 'Dry Grapefruit'],
                'heart'     => ['Atlas Cedarwood', 'Leather Suede'],
                'base'      => ['Rich Amber Resin', 'Smoked Oud'],
            ],
            'scarlet' => [
                'intensity' => 'Balanced',
                'top'       => ['Wild Red Plum', 'Blood Orange'],
                'heart'     => ['Velvet Rose', 'Warm Spices'],
                'base'      => ['Ambergris Accord', 'Vanilla Bean'],
            ],
            'ultimate desire' => [
                'intensity' => 'Intense',
                'top'       => ['Saffron Spice', 'Toasted Almond'],
                'heart'     => ['Roasted Tonka', 'Smoked Labdanum'],
                'base'      => ['Rich Amber', 'Madagascar Vanilla'],
            ],
        ];

        $key = strtolower(trim($product->name));

        return $catalog[$key] ?? [
            'intensity' => 'Balanced',
            'top'       => ['Crisp Bergamot', 'Pink Pepper'],
            'heart'     => ['White Iris', 'Aromatic Cedar'],
            'base'      => ['Warm Amber', 'Skin Musk'],
        ];
    }

    public function index()
    {
        $products = Product::orderBy('id')->get();

        $curatedPairings = [
            [
                'title'  => 'Monochrome Studio',
                'base'   => 'Phantom',
                'accent' => 'Eclara',
                'note'   => 'Smoked dark oud brightened by crisp Sicilian lemon and white tea.',
            ],
            [
                'title'  => 'Velvet Contrast',
                'base'   => 'Reign',
                'accent' => 'Blush',
                'note'   => 'Dry cedarwood and suede softened with translucent damask rose petals.',
            ],
            [
                'title'  => 'Nocturne Signature',
                'base'   => 'Ultimate Desire',
                'accent' => 'Ace',
                'note'   => 'Resinous saffron amber cut cleanly by chilled bergamot and white cedar.',
            ],
        ];

        return view('layering.index', compact('products', 'curatedPairings'));
    }

    public function blend(Request $request)
    {
        $baseProduct   = Product::find($request->input('base_product_id'));
        $accentProduct = Product::find($request->input('accent_product_id'));

        if (!$baseProduct || !$accentProduct) {
            return redirect()
                ->route('layering.index')
                ->with('error', 'Please select both a base perfume and an accent perfume.');
        }

        if ($baseProduct->id === $accentProduct->id) {
            return redirect()
                ->route('layering.index')
                ->with('error', 'Please choose two different NAEZE perfumes to create a layered accord.');
        }

        $baseMeta   = $this->getScentMetadata($baseProduct);
        $accentMeta = $this->getScentMetadata($accentProduct);

        $accordName  = "{$baseProduct->name} × {$accentProduct->name}";
        $mergedTop   = array_values(array_unique(array_merge($accentMeta['top'], array_slice($baseMeta['top'], 0, 1))));
        $mergedHeart = array_values(array_unique(array_merge($baseMeta['heart'], array_slice($accentMeta['heart'], 0, 1))));
        $mergedBase  = array_values(array_unique(array_merge($baseMeta['base'], array_slice($accentMeta['base'], 0, 1))));

        $bothIntense = $baseMeta['intensity'] === 'Intense' && $accentMeta['intensity'] === 'Intense';
        $bothAiry    = $baseMeta['intensity'] === 'Airy' && $accentMeta['intensity'] === 'Airy';
        $hasIntense  = $baseMeta['intensity'] === 'Intense' || $accentMeta['intensity'] === 'Intense';

        if ($bothIntense) {
            $sprayRatio   = "1 spray {$baseProduct->name} · 1 spray {$accentProduct->name} (pulse points)";
            $longevity    = '11 – 14 Hours (Deep Extrait Trail)';
            $synergyLabel = 'Nocturnal Depth';
            $bestMoment   = 'After Dark & Formal Evenings';
        } elseif ($bothAiry) {
            $sprayRatio   = "2 sprays {$baseProduct->name} · 2 sprays {$accentProduct->name} (collar & wrists)";
            $longevity    = '7 – 9 Hours (Luminous Aura)';
            $synergyLabel = 'Luminous Clarity';
            $bestMoment   = 'Studio Mornings & Warm Weather';
        } elseif ($hasIntense) {
            $sprayRatio   = "2 sprays {$baseProduct->name} first · 1 mist {$accentProduct->name} overtop";
            $longevity    = '10 – 12 Hours (Balanced Sillage)';
            $synergyLabel = 'Chiaroscuro Balance';
            $bestMoment   = 'Day-to-Evening Signature Wear';
        } else {
            $sprayRatio   = "2 sprays {$baseProduct->name} · 1 spray {$accentProduct->name}";
            $longevity    = '9 – 11 Hours (Layered Extrait)';
            $synergyLabel = 'Architectural Contrast';
            $bestMoment   = 'Everyday Atelier Wear';
        }

        $baseNoteLead   = strtolower($baseMeta['base'][0]);
        $accentNoteLead = strtolower($accentMeta['top'][0]);
        $heartNoteLead  = strtolower($mergedHeart[0]);

        $profileSummary = "Anchoring {$baseProduct->name}'s {$baseNoteLead} foundation beneath {$accentProduct->name}'s {$accentNoteLead} opening creates a bespoke monochrome tension—luminous on first air, deepening through {$heartNoteLead} into a lingering {$baseNoteLead} signature.";

        return view('layering.result', compact(
            'baseProduct',
            'accentProduct',
            'accordName',
            'synergyLabel',
            'sprayRatio',
            'longevity',
            'bestMoment',
            'profileSummary',
            'mergedTop',
            'mergedHeart',
            'mergedBase'
        ));
    }
}