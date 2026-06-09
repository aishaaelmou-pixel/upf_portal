<?php

namespace App\Http\Controllers\Professor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LibraryController extends Controller
{
    public function index(Request $request)
    {
        $query     = $request->get('q', '');
        $category  = $request->get('category', 'all');
        $resources = $this->getResources($query, $category);
        $favorites = session('library_favorites', []);

        return view('professor.library.index', compact('resources', 'query', 'category', 'favorites'));
    }

    public function toggleFavorite(Request $request)
    {
        $data = $request->validate(['resource_id' => ['required', 'string']]);
        $favs = session('library_favorites', []);

        if (in_array($data['resource_id'], $favs)) {
            $favs = array_values(array_diff($favs, [$data['resource_id']]));
            $msg  = 'Retiré des favoris.';
        } else {
            $favs[] = $data['resource_id'];
            $msg    = 'Ajouté aux favoris.';
        }
        session(['library_favorites' => $favs]);
        return back()->with('success', $msg);
    }

    private function getResources(string $query, string $category): array
    {
        $all = [
            // Thèses
            ['id'=>'th1','cat'=>'these','title'=>'Deep Learning pour la classification d\'images médicales','authors'=>'Alami M., Bennani F.','year'=>2024,'source'=>'Université Mohammed V','type'=>'PDF','link'=>'https://www.google.com/search?q=deep+learning+images+medicales+these'],
            ['id'=>'th2','cat'=>'these','title'=>'Optimisation des algorithmes de tri distribué','authors'=>'El Idrissi Y.','year'=>2023,'source'=>'ENSIAS','type'=>'PDF','link'=>'https://www.google.com/search?q=algorithmes+tri+distribue+these'],
            ['id'=>'th3','cat'=>'these','title'=>'Sécurité des systèmes IoT en milieu industriel','authors'=>'Tazi S.','year'=>2024,'source'=>'UPF','type'=>'PDF','link'=>'https://www.google.com/search?q=securite+IoT+industriel+these'],
            // Articles
            ['id'=>'ar1','cat'=>'article','title'=>'Transformer Models in Natural Language Processing','authors'=>'Vaswani et al.','year'=>2023,'source'=>'arXiv','type'=>'Article','link'=>'https://arxiv.org/search/?query=transformer+nlp'],
            ['id'=>'ar2','cat'=>'article','title'=>'Blockchain Applications in Academic Credentialing','authors'=>'Chen L., Wang X.','year'=>2024,'source'=>'IEEE Xplore','type'=>'Article','link'=>'https://ieeexplore.ieee.org/search/searchresult.jsp?queryText=blockchain+academic+credentialing'],
            ['id'=>'ar3','cat'=>'article','title'=>'Federated Learning for Privacy-Preserving AI','authors'=>'Li T. et al.','year'=>2024,'source'=>'Nature MI','type'=>'Article','link'=>'https://www.nature.com/search?q=federated+learning+privacy'],
            // Ouvrages
            ['id'=>'ou1','cat'=>'ouvrage','title'=>'Introduction to Algorithms (4th ed.)','authors'=>'Cormen, Leiserson, Rivest','year'=>2022,'source'=>'MIT Press','type'=>'Livre','link'=>'https://www.google.com/search?q=introduction+to+algorithms+cormen+4th+edition'],
            ['id'=>'ou2','cat'=>'ouvrage','title'=>'Artificial Intelligence: A Modern Approach','authors'=>'Russell & Norvig','year'=>2021,'source'=>'Pearson','type'=>'Livre','link'=>'https://www.google.com/search?q=artificial+intelligence+modern+approach+russell+norvig'],
            ['id'=>'ou3','cat'=>'ouvrage','title'=>'Clean Code: A Handbook of Agile Software','authors'=>'Robert C. Martin','year'=>2008,'source'=>'Prentice Hall','type'=>'Livre','link'=>'https://www.google.com/search?q=clean+code+robert+martin'],
            // Revues
            ['id'=>'re1','cat'=>'revue','title'=>'IEEE Transactions on Neural Networks','authors'=>'IEEE','year'=>2024,'source'=>'IEEE','type'=>'Revue','link'=>'https://ieeexplore.ieee.org/xpl/RecentIssue.jsp?punumber=5962385'],
            ['id'=>'re2','cat'=>'revue','title'=>'Journal of Machine Learning Research','authors'=>'JMLR','year'=>2024,'source'=>'JMLR','type'=>'Revue','link'=>'https://www.jmlr.org/'],
            // Bases de données
            ['id'=>'bd1','cat'=>'bdd','title'=>'IEEE Xplore — Base de données technique','authors'=>'IEEE','year'=>2024,'source'=>'IEEE','type'=>'Base','link'=>'https://ieeexplore.ieee.org/'],
            ['id'=>'bd2','cat'=>'bdd','title'=>'ACM Digital Library','authors'=>'ACM','year'=>2024,'source'=>'ACM','type'=>'Base','link'=>'https://dl.acm.org/'],
            ['id'=>'bd3','cat'=>'bdd','title'=>'Google Scholar','authors'=>'Google','year'=>2024,'source'=>'Google','type'=>'Base','link'=>'https://scholar.google.com/'],
            ['id'=>'bd4','cat'=>'bdd','title'=>'Scopus — Elsevier','authors'=>'Elsevier','year'=>2024,'source'=>'Elsevier','type'=>'Base','link'=>'https://www.scopus.com/'],
        ];

        $filtered = array_filter($all, function($r) use ($query, $category) {
            $matchCat = $category === 'all' || $r['cat'] === $category;
            $matchQ   = !$query || stripos($r['title'].$r['authors'], $query) !== false;
            return $matchCat && $matchQ;
        });

        return array_values($filtered);
    }
}
