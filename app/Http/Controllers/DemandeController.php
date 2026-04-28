<?php

namespace App\Http\Controllers;

use App\Mail\DemandeSoumise;
use App\Mail\DemandeTraitee;
use App\Mail\StockInsuffisantMail;
use App\Models\Article;
use App\Models\Categorie;
use App\Models\Demande;
use App\Models\LigneDemande;
use App\Models\Service;
use App\Models\Utilisateur;
use App\Notifications\DemandeNotification;
use ArPHP\I18N\Arabic;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DemandeController extends Controller
{
    public function create()
    {
        // Vérifier si l'utilisateur a un service assigné
        if (!auth()->user()->service_id) {
            return redirect()->route('profile.edit')
                ->with('error', 'Veuillez d\'abord compléter votre profil en sélectionnant votre service avant de faire une demande.');
        }

        $articles = Article::orderBy('nom')->get();
        $categories = Categorie::orderBy('nom')->get();
        $services = Service::orderBy('nom')->get();
        return view('fonctionnaire.demandes.create', compact('articles', 'services', 'categories'));
    }

    public function createForResponsable()
    {
        // Vérifier si l'utilisateur a un service assigné
        if (!auth()->user()->service_id) {
            return redirect()->route('profile.edit')
                ->with('error', 'Veuillez d\'abord compléter votre profil en sélectionnant votre service avant de faire une demande.');
        }

        $articles = Article::orderBy('nom')->get();
        $categories = Categorie::orderBy('nom')->get();
        return view('responsable.demandes.create', compact('articles', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'articles'  => 'required|array',
            'quantites' => 'required|array',
            'motif'     => 'required',
        ]);

        $articlesIds = $request->articles;
        $quantites   = $request->quantites;

        // Vérification articles existants
        foreach ($articlesIds as $i => $articleId) {
            $article = Article::find($articleId);
            if (!$article) {
                return back()->with('error', "Article invalide.");
            }
        }

        DB::beginTransaction();

        try {
            $demande = Demande::create([
                'date'                 => now(),
                'statut'               => 'en_attente',
                'motif'                => $request->motif,
                'service_id'           => auth()->user()->service_id,
                'utilisateur_id'       => auth()->id(),
                'notified_responsable' => true, // Nouvelle demande pour le responsable
            ]);

            foreach ($articlesIds as $i => $articleId) {
                LigneDemande::create([
                    'demande_id'        => $demande->id,
                    'article_id'        => $articleId,
                    'quantite_demandee' => $quantites[$i],
                ]);
            }



            // Notifier par email tous les responsables ET admins
            $destinataires = Utilisateur::whereIn('role', ['responsable', 'admin'])->get();
            $emailStatus = "Emails envoyés avec succès.";
            $anyFail = false;

            foreach ($destinataires as $dest) {
                try {
                    Mail::to($dest->email)->send(new DemandeSoumise($demande));
                } catch (\Exception $e) {
                    $anyFail = true;
                    \Log::error("Échec envoi email à {$dest->email} : " . $e->getMessage());
                }
            }

            if ($anyFail) {
                $emailStatus = "Attention : Certains emails n'ont pas pu être envoyés. Vérifiez la configuration SMTP.";
            }

            // Notification base de données
            Notification::send($destinataires, new DemandeNotification($demande, 'creation'));

            DB::commit();

            // Rediriger selon le rôle
            $role = auth()->user()->role;
            if ($role === 'responsable' || $role === 'admin') {
                return redirect()->route('demandes.index')->with('success', "Demande #{$demande->id} enregistrée. " . $emailStatus);
            }
            return redirect()->route('demandes.mesdemandes')->with('success', "Demande #{$demande->id} soumise. " . $emailStatus);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error("Erreur création demande : " . $e->getMessage());
            return back()->withInput()->with('error', 'Erreur lors de la création de la demande : ' . $e->getMessage());
        }
    }

    public function index(Request $request) // Responsable
    {
        $query = Demande::with(['utilisateur', 'lignes.article', 'service']);

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        if ($request->filled('service_id')) {
            $query->where('service_id', $request->service_id);
        }
        if ($request->filled('article_id')) {
            $query->whereHas('lignes', function ($q) use ($request) {
                $q->where('article_id', $request->article_id);
            });
        }
        if ($request->filled('annee')) {
            $query->whereYear('date', $request->annee);
        }

        $demandes = $query->latest()->get();

        // Marquer comme vues par le responsable
        Demande::where('notified_responsable', true)->update(['notified_responsable' => false]);

        $services = Service::all();
        // Liste des années disponibles
        $annees = Demande::selectRaw('YEAR(date) as annee')->distinct()->orderByDesc('annee')->pluck('annee');
        return view('responsable.demandes.index', compact('demandes', 'services', 'annees'));
    }

    public function traiter(Request $request, $id)
    {
        $demande = Demande::findOrFail($id);

        if ($demande->statut !== 'en_attente') {
            return back()->with('error', 'Cette demande a déjà été traitée');
        }

        $action = $request->action;

        if ($action === 'rejetee' && empty($request->motif)) {
            return back()->with('error', 'Motif obligatoire pour le rejet');
        }

        DB::beginTransaction();

        try {
            // Enregistrer les observations (optionnel)
            if ($request->has('observations')) {
                foreach ($request->observations as $ligneId => $obs) {
                    $ligne = LigneDemande::where('demande_id', $demande->id)->where('id', $ligneId)->first();
                    if ($ligne) {
                        $ligne->update(['observation' => $obs]);
                    }
                }
            }

            if ($action === 'accepter') {
                $insuffisants = [];
                
                // Vérification globale du stock d'abord
                foreach ($demande->lignes as $ligne) {
                    $article = Article::lockForUpdate()->find($ligne->article_id);
                    if ($ligne->quantite_demandee > $article->quantite) {
                        $insuffisants[] = [
                            'nom' => $article->nom,
                            'demande' => $ligne->quantite_demandee,
                            'actuel' => $article->quantite
                        ];
                    }
                }

                if (!empty($insuffisants)) {
                    DB::rollBack();
                    
                    // Envoyer email d'avertissement de stock insuffisant
                    try {
                        Mail::to($demande->utilisateur->email)->send(new StockInsuffisantMail($demande, $insuffisants));
                        $extraMsg = " Le demandeur a été averti par email.";
                    } catch (\Exception $mailErr) {
                        $extraMsg = " (Échec envoi email d'avertissement)";
                    }

                    return back()->with('error', "Stock insuffisant pour certains articles. La validation a été annulée." . $extraMsg);
                }

                // Si tout est OK, on décrémente
                foreach ($demande->lignes as $ligne) {
                    $article = Article::lockForUpdate()->find($ligne->article_id);
                    $article->quantite -= $ligne->quantite_demandee;
                    $article->save();
                }

                $demande->statut = 'acceptee';
                $demande->motif  = $request->motif ?? 'Acceptée';
            } else {
                $demande->statut = 'rejetee';
                $demande->motif  = $request->motif;
            }

            $demande->date_decision = now();
            $demande->notified_fonctionnaire = true;
            $demande->save();

            // Envoyer email de confirmation finale
            $emailInfo = "Notification envoyée par email.";
            try {
                Mail::to($demande->utilisateur->email)->send(new DemandeTraitee($demande));
            } catch (\Exception $e) {
                $emailInfo = "Échec de la notification finale (Erreur : " . $e->getMessage() . ").";
            }

            // Notification base de données
            $type = ($demande->statut === 'acceptee') ? 'validation' : 'rejet';
            $demande->utilisateur->notify(new DemandeNotification($demande, $type));

            DB::commit();
            return redirect()->route('demandes.index')->with('success', 'Demande traitée avec succès. ' . $emailInfo);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Échec du traitement : ' . $e->getMessage());
        }
    }

    public function mesDemandes(Request $request)
    {
        $query = auth()->user()->demandes()->with('lignes.article', 'service')->latest();
        
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        if ($request->filled('annee')) {
            $query->whereYear('date', $request->annee);
        }

        $demandes = $query->get();

        // Marquer comme lues pour le fonctionnaire connecté
        auth()->user()->demandes()->where('notified_fonctionnaire', true)->update(['notified_fonctionnaire' => false]);

        // Années disponibles des demandes de cet utilisateur
        $annees = auth()->user()->demandes()->selectRaw('YEAR(date) as annee')->distinct()->orderByDesc('annee')->pluck('annee');
        return view('fonctionnaire.demandes.index', compact('demandes', 'annees'));
    }

    private function fixArabic($text)
    {
        if (empty($text)) return '';
        $arabic = new Arabic();
        return $arabic->utf8Glyphs($text);
    }

    public function downloadPDF($id)
    {
        $demande = Demande::with(['utilisateur', 'lignes.article', 'service'])->findOrFail($id);

        if ($demande->statut !== 'acceptee') {
            return back()->with('error', "Seules les demandes acceptées peuvent être imprimées.");
        }

        $arabicObj = new Arabic();

        // Préparation des textes arabes (shaping + reordering pour DomPDF)
        $texts = [
            'univ'   => $arabicObj->utf8Glyphs("جامعة محمد الأول"),
            'school' => $arabicObj->utf8Glyphs("المدرسة الوطنية للتجارة و التسيير"),
            'city'   => $arabicObj->utf8Glyphs("وجدة"),
            'footer' => $arabicObj->utf8Glyphs("المدرسة الوطنية للتجارة والتسيير- ص ب 658 وجدة 60000 - الهاتف: 0536506989 الفاكس: 0536506984"),
            'nom'    => $arabicObj->utf8Glyphs($demande->utilisateur->nom),
            'service' => $arabicObj->utf8Glyphs($demande->service->nom),
        ];

        $pdf = Pdf::loadView('pdf.decharge', compact('demande', 'texts'));
        
        return $pdf->download('decharge_magasin_' . $demande->id . '.pdf');
    }

    public function edit($id)
    {
        $demande = Demande::with('lignes.article')->findOrFail($id);

        // Seule une demande en attente peut être modifiée
        if ($demande->statut !== 'en_attente') {
            return back()->with('error', "Cette demande ne peut plus être modifiée.");
        }

        // Seul l'utilisateur qui a fait la demande peut modifier
        if (auth()->id() !== $demande->utilisateur_id) {
            return abort(403, "Seul le créateur de la demande peut la modifier.");
        }

        $articles = Article::all();
        $categories = Categorie::orderBy('nom')->get();
        return view('demandes.edit', compact('demande', 'articles', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $demande = Demande::findOrFail($id);

        if ($demande->statut !== 'en_attente') {
            return back()->with('error', "Modification impossible.");
        }

        if (auth()->id() !== $demande->utilisateur_id) {
            return abort(403, "Seul le créateur de la demande peut la modifier.");
        }

        $request->validate([
            'motif' => 'nullable|string',
            'articles' => 'required|array|min:1',
            'articles.*' => 'required|exists:articles,id',
            'quantites' => 'required|array',
            'quantites.*' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            $demande->update([
                'motif' => $request->motif
            ]);

            // Supprimer les anciennes lignes et créer les nouvelles
            $demande->lignes()->delete();

            foreach ($request->articles as $i => $articleId) {
                LigneDemande::create([
                    'demande_id' => $demande->id,
                    'article_id' => $articleId,
                    'quantite_demandee' => $request->quantites[$i],
                ]);
            }

            DB::commit();
            
            $route = (auth()->user()->role === 'fonctionnaire') ? 'demandes.mesdemandes' : 'demandes.index';
            return redirect()->route($route)->with('success', "Demande #{$demande->id} mise à jour avec succès.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', "Erreur lors de la mise à jour : " . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $demande = Demande::findOrFail($id);

        // Seul le créateur peut supprimer (Strict)
        if (auth()->id() !== $demande->utilisateur_id) {
            return back()->with('error', "Vous ne pouvez supprimer que vos propres demandes.");
        }

        // Seule une demande en attente peut être supprimée
        if ($demande->statut !== 'en_attente') {
            return back()->with('error', "Vous ne pouvez supprimer que les demandes en attente.");
        }
        
        $demande->lignes()->delete();
        $demande->delete();

        return back()->with('success', "La demande #{$id} a été supprimée définitivement.");
    }
}