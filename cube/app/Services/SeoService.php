<?php

namespace App\Services;

class SeoService
{
    /**
     * Generate SEO content for a given category.
     *
     * @param mixed $currentCategory The category object (e.g. Eloquent model)
     * @return string|null The generated HTML or null
     */
    public function generateSeoContent($currentCategory)
    {
        if (!$currentCategory) {
            return null;
        }

        $library = config('seo');
        if (!is_array($library)) {
            return null;
        }

        $finalHtml = '';

        // 1. VARIABLES UTILES
        $id = $currentCategory->idcategorie;
        $catName = $currentCategory->nomcategorie;
        
        // On sécurise le parent au cas où on est tout en haut
        $parentName = $currentCategory->parent ? $currentCategory->parent->nomcategorie : null;

        // =========================================================
        // PRIORITÉ 1 : EST-CE QU'IL Y A UN TEXTE POUR CET ID PRÉCIS ?
        // =========================================================
        if (isset($library[$id])) {
            $finalHtml .= $library[$id];
        }

        // =========================================================
        // PRIORITÉ 2 : LOGIQUE PAR NOM (FAMILLE)
        // =========================================================
        
        // A. Si on est sur une catégorie PARENTE connue par son nom
        if (isset($library[$catName]) && empty($finalHtml)) {
            if (is_array($library[$catName])) {
                $finalHtml .= $library[$catName]['global_text'];
            } else {
                $finalHtml .= $library[$catName];
            }
        }
        // B. Si on est sur une SOUS-CATÉGORIE
        elseif ($parentName && isset($library[$parentName]) && is_array($library[$parentName])) {
            
            // On ajoute le texte du PARENT
            if (isset($library[$parentName]['global_text'])) {
                 $finalHtml .= $library[$parentName]['global_text'];
            }

            // On regarde si l'enfant est défini dans 'sub_categories' du parent
            if (isset($library[$parentName]['sub_categories'][$catName])) {
                $finalHtml .= $library[$parentName]['sub_categories'][$catName];
            }
        }

        return $finalHtml;
    }
}
