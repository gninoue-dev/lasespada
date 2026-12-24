#!/usr/bin/env python3
"""Ce code permet de tester le site du début à la fin, sur une base neuve (fraude.sql importé).
Pour lancer : python3 tests/parcours.py http://127.0.0.1:8091/
"""
import datetime, http.cookiejar, re, struct, sys, time, urllib.error, urllib.parse, urllib.request, zlib
URL = sys.argv[1]; bilan = [0, 0]
def verifier(nom, ok):
    bilan[not ok] += 1; print(('OK    ' if ok else 'ÉCHEC ') + nom)
def png():
    bloc = lambda t, d: struct.pack('>I', len(d)) + t + d + struct.pack('>I', zlib.crc32(t + d))
    return b'\x89PNG\r\n\x1a\n' + bloc(b'IHDR', struct.pack('>IIBBBBB', 1, 1, 8, 2, 0, 0, 0)) + bloc(b'IDAT', zlib.compress(b'\0\xff\0\0')) + bloc(b'IEND', b'')
class Client:
    def __init__(self):
        self.o = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar())); self.jeton = ''
    def faire(self, chemin, corps=None, entetes={}):
        try: r = self.o.open(urllib.request.Request(URL + chemin, corps, entetes))
        except urllib.error.HTTPError as e: r = e
        self.code, self.url, self.octets = r.status, r.geturl(), r.read(); self.page = self.octets.decode(errors='replace')
        m = re.search(r'name="csrf" value="(\w+)"', self.page); self.jeton = m[1] if m else self.jeton
        if re.search(r'(Warning|Notice|Fatal error|Deprecated)</b>', self.page): verifier("pas d'erreur PHP sur " + chemin, False)
    get = faire
    def post(self, chemin, csrf=True, fichiers=None, **d):
        if csrf: d['csrf'] = self.jeton
        if not fichiers: return self.faire(chemin, urllib.parse.urlencode(d).encode())
        b = 'limiteDeTest'; corps = b''.join(f'--{b}\r\nContent-Disposition: form-data; name="{k}"\r\n\r\n{v}\r\n'.encode() for k, v in d.items())
        for k, (nom, data) in fichiers.items(): corps += f'--{b}\r\nContent-Disposition: form-data; name="{k}"; filename="{nom}"\r\nContent-Type: application/octet-stream\r\n\r\n'.encode() + data + b'\r\n'
        self.faire(chemin, corps + f'--{b}--\r\n'.encode(), {'Content-Type': 'multipart/form-data; boundary=' + b})
    def connecter(self, email, mdp): self.get('public/connexion.php'); self.post('public/connexion.php', email=email, mdp=mdp); return self

admin = Client().connecter('admin@fraude.ci', 'admin123'); verifier('connexion administrateur', 'admin/dashbord' in admin.url)
c = Client().connecter('mamadou@test.ci', 'test1234'); verifier('connexion assuré', 'public/dashbord' in c.url)
c.get('admin/liste_sinistres.php'); verifier('admin interdit aux assurés', 'admin/' not in c.url)
c = Client().connecter('seydou@test.ci', 'test1234'); verifier('compte frauduleux suspendu', 'suspendu' in c.page)
c = Client(); c.get('public/connexion.php'); c.post('public/connexion.php', csrf=False, email='x', mdp='y'); verifier('formulaire sans jeton refusé', c.code == 403)
mail = f't{time.time_ns()}@test.ci'; c = Client(); c.get('public/inscription.php')
c.post('public/inscription.php', nom='<b>Test</b>', prenom='Awa', email=mail, mdp='court', confirmation='court'); verifier('mot de passe court refusé', '8 caract' in c.page)
c.post('public/inscription.php', nom='<b>Test</b>', prenom='Awa', email=mail, mdp='motdepasse', confirmation='motdepasse'); verifier('inscription', 'connexion' in c.url)
c.connecter(mail, 'motdepasse'); verifier('nom échappé', '&lt;b&gt;' in c.page and '<b>Test' not in c.page)
jour = lambda n: (datetime.date.today() - datetime.timedelta(n)).isoformat()
d = dict(type_sinistre='Vol', localisation='Abidjan', date_sinistre=jour(5), date_declaration=jour(0), duree_ecoulee='10:00', montant_estime='100000', description='Fait <script>', temoins='Oui')
f = 'public/declarer.php'; c.get(f)
c.post(f, fichiers={'preuves': ('virus.php', b'<?php echo 1;')}, **d); verifier('fichier PHP refusé', 'non autoris' in c.page)
c.post(f, fichiers={'preuves': ('p.png', png())}, **{**d, 'date_sinistre': jour(-3)}); verifier('date future refusée', 'futur' in c.page)
c.post(f, fichiers={'preuves': ('p.png', png()), 'rapport_police': ('r.pdf', b'%PDF-1.4')}, **d); verifier('déclaration normale', 'succès' in c.page)
n1 = int(re.search(r'#(\d+)</strong>', c.page)[1])
c.post(f, fichiers={'preuves': ('p.png', png())}, **{**d, 'montant_estime': '9000000', 'temoins': 'Non', 'date_sinistre': jour(0)}); n2 = int(re.search(r'#(\d+)</strong>', c.page)[1])
c.get('public/historiques.php'); verifier('historique : 2 dossiers en attente', c.page.count('En attente') == 2)
fiche = lambda n: admin.get(f'admin/detail_sinistre.php?id={n}')
fiche(n1); verifier('dossier normal : montant et niveau', '100 000 FCFA' in admin.page and '>Normal<' in admin.page and '0/100' in admin.page and '&lt;script&gt;' in admin.page)
fiche(n2); verifier('dossier suspect : 85/100, frauduleux, raisons', '85/100' in admin.page and '>Frauduleux<' in admin.page and 'Déclaré le jour même' in admin.page)
p = re.search(r'preuve\.php\?id=(\d+)', admin.page)[0]
admin.get('admin/' + p); verifier("preuve lisible par l'admin", admin.octets == png())
c.get('admin/' + p); verifier("preuve illisible par l'assuré", c.octets != png())
for valeur, texte in (('validé', 'Validé'), ('rejeté', 'Refusé')):
    fiche(n1); admin.post(f'admin/detail_sinistre.php?id={n1}', decision=valeur); verifier(f'décision « {texte} »', f'>{texte}<' in admin.page)
c.get('public/historiques.php'); verifier("décision visible par l'assuré", 'Refusé' in c.page)
for q in ('all', 'pending', 'valid', 'refused', 'fraud'): admin.get('admin/liste_sinistres.php?filtre=' + q); verifier('filtre ' + q, admin.code == 200 and (f'#{n1}<' in admin.page) == (q in ('all', 'refused')))
admin.get('admin/gestion_alertes.php'); verifier('alerte créée', 'fraude_probable' in admin.page)
a = re.search(r'name="alerte_id" value="(\d+)"', admin.page)[1]; avant = admin.page.count('name="alerte_id"')
admin.post('admin/gestion_alertes.php', alerte_id=a); verifier('alerte traitée et conservée', 'Traitée' in admin.page and admin.page.count('name="alerte_id"') == avant - 1)
c.connecter(mail, 'motdepasse'); Client().get(''); d2 = Client().connecter(mail, 'motdepasse'); verifier('compte suspendu après fraude', 'suspendu' in d2.page)
print(f'{bilan[0]} réussis, {bilan[1]} échoués'); sys.exit(bool(bilan[1]))
