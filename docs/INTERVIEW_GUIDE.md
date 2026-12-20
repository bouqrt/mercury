# Mercury en entretien

## Présentation en une minute

« Mercury est un CRM personnel. Au lieu de chercher dans plusieurs fichiers, on ouvre une fiche et on retrouve les coordonnées, le groupe et les derniers échanges. Mon projet de départ utilisait Laravel pour gérer les contacts et les groupes. En étudiant les routes, j’ai constaté que les données n’étaient pas séparées par utilisateur. La modernisation assistée a introduit l’authentification et une clé de propriétaire. Le contrôle continue jusque dans la validation des groupes. Un utilisateur peut désormais conserver la même adresse de contact qu’un autre sans partager sa fiche. Les tests couvrent aussi la conservation des contacts quand un groupe disparaît et le rejet d’un CSV invalide. »

## Architecture et contributions

Le dépôt initial proposait les opérations CRUD et des filtres simples. La maintenance fournissait les groupes au formulaire d’édition. La modernisation a ajouté la persistance de group_id dans le modèle, le cloisonnement, les favoris, les notes, les échanges CSV et la navigation responsive.

Suivre contacts.show dans routes/web.php. Le middleware charge la session, ContactController recherche une fiche accessible, charge le groupe par Eloquent et pagine les interactions dans Blade. Docker assemble Vite, installe les dépendances de production et lance Apache. La base de démonstration est indépendante.

## Quinze questions et réponses

1. **Quel est le besoin ?** Préparer un échange en retrouvant rapidement tout l’historique du contact.
2. **Pourquoi une table interactions ?** Un contact possède plusieurs échanges datés et typés.
3. **Quel est le rôle de group_id ?** Il associe facultativement une fiche à un groupe.
4. **Pourquoi ajouter group_id à fillable ?** Le contrôleur le validait mais le modèle l’écartait pendant la création.
5. **Que fait l’authentification ?** Elle identifie le compte qui détient la session.
6. **Que fait l’autorisation ?** Elle vérifie que la ressource recherchée appartient à ce compte.
7. **Pourquoi garder les anciens propriétaires à NULL ?** Aucune donnée ne prouve qu’un compte particulier possède les anciennes fiches.
8. **Pourquoi un index composé ?** Une même adresse peut être utilisée par plusieurs comptes sans doublon interne.
9. **Pourquoi grouper les conditions OR ?** Les résultats doivent toujours rester limités à l’utilisateur.
10. **Comment éviter N+1 ?** Charger les groupes par anticipation et utiliser withCount pour les totaux.
11. **Pourquoi ne pas supprimer les contacts avec le groupe ?** La catégorie est facultative, le contact garde sa valeur.
12. **Comment éviter un import partiel ?** Vérifier toutes les lignes puis ouvrir une transaction.
13. **Pourquoi protéger certaines cellules CSV ?** Un tableur peut interpréter certains préfixes comme une formule.
14. **Pourquoi exclure les notes du CSV ?** Le transfert des coordonnées ne nécessite pas les comptes rendus privés.
15. **Que tester en priorité ?** Une tentative de lecture et d’écriture sur un contact d’un autre compte, puis le contrôle de la base.
