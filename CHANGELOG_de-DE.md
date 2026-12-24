# 1.21.0
- CSV-Export „Suchbegriffe“ enthält jetzt alles je Begriff: Umschreibung mit Status, die 5 wichtigsten Produkte, Daumen hoch/runter und die Texte der Rückmeldungen
- Suchfenster: „Gefällt Ihnen das Suchergebnis?“ steht bei Trefferlisten mit „Mehr laden“ links über den Filtern (am Handy über den Treffern) statt ganz unten

# 1.20.2
- Fehlerbehebung: Rückmeldungen zum Suchergebnis (Daumen hoch/runter und Text) aus Suchfenster und Ergebnisseite wurden seit 1.14.0 nicht gespeichert (`/nova-search/feedback` antwortete im Browser mit HTTP 403)

# 1.20.1
- Fehlerbehebung: Suchen, Klicks und Warenkorb aus Suchfenster und App wurden seit 1.16.0 nicht mehr gezählt (`/nova-search/track` antwortete mit HTTP 500, falsch zugeordneter Dienst-Aufruf). Die Suche lernt damit wieder
- Fehlerbehebung: „Treffer für andere Fahrzeugmodelle“ nennt wieder den Namen des gewählten Fahrzeugs

# 1.20.0
- Synonyme aus mehreren Wörtern („batterie 6volt, batterie 6v“) wirken jetzt: Die Wortgruppe wird im Suchbegriff durch den ersten Begriff der Gruppe ersetzt, dessen Wörter alle im Shop vorkommen. Vorher blieb die Suche bei 0 Treffern, weil jedes Wort einzeln passen musste
- Gepflegte Synonyme gehen vor gelernte bzw. von Claude vorgeschlagene Umschreibungen („ähnlicher Begriff“): Enthält der Suchbegriff ein Synonym, wird keine Umschreibung angewendet (vorher sprang z. B. „auspuffdichtung“ auf „abgasanlage“)

# 1.19.2
- Fehlerbehebung: Die geplante Aufgabe „Kunden kauften auch“ / „Ähnliche Artikel“ (`AlsoBoughtTask`) hatte keinen registrierten Handler (Tag `messenger.message_handler` fehlte). Der Worker meldete „No handler for message Nova\\Search\\ScheduledTask\\AlsoBoughtTask“ und verwarf die Nachricht – die tägliche Neuberechnung lief nie. Über `bin/console nova-search:also-bought` ging es weiterhin

# 1.19.1
- „Ähnliche Artikel“ vergleicht standardmäßig nur die **Hauptgruppe** der Teileart (erste Ziffer, z. B. alle 6xx) statt der genauen Teileart – sonst blieben zu viele Artikel ohne Treffer. Einstellbar: „Vergleich nach den ersten … Ziffern“ (1 = Hauptgruppe, 2 = Untergruppe, 3 = genaue Teileart)

# 1.19.0
- Neu: **„Ähnliche Artikel“** (Einstellungen → Reiter „Kunden kauften auch“, Standard aus). Einmal täglich – zusammen mit „Kunden kauften auch“ und über `bin/console nova-search:also-bought` – werden Artikel mit derselben Teileart (Produkt-Zusatzfeld, Standard `nova_teileart`, maßgeblich die führenden Ziffern) als weiteres Cross-Selling gespeichert, die meistverkauften zuerst, höchstens 12. Auf der Produktseite erscheint es als Reiter neben dem festen Cross-Selling; ein gewähltes Fahrzeug filtert die Anzeige (Nova Fahrzeugauswahl). Eigene Cross-Sellings bleiben unberührt

# 1.18.0
- **Einstellungen übersichtlich im Modul:** *Erweiterungen → Nova Suche* hat einen neuen Reiter **„Einstellungen“** mit Unterreitern **Suchfenster** (Sofortsuche, Startansicht, Treffer) · **Lernen & KI** (Lernen aus dem Kundenverhalten, Rückmeldung, Claude) · **Treffer finden** (Wortteile, Nummernsuche, Ausgeschlossene Produkte) · **Kunden kauften auch** – statt einer langen Seite. Verkaufskanal-Umschalter und Vererbung wie gewohnt; „Speichern“ sichert die Änderungen aller Unterreiter
- Gleiche Werte wie in der Plugin-Konfiguration (`NovaSearch.config.*`), keine Migration. Die klassische Plugin-Konfiguration funktioniert weiter und zeigt oben einen Hinweis mit Link in den neuen Reiter; der Knopf „Einstellungen“ in Auswertung und Listen öffnet jetzt ebenfalls den Reiter
- Einige Hilfetexte gekürzt und klarer formuliert (keine Funktionsänderung)

# 1.17.1
- „Kunden kauften auch“ erscheint auf der Produktseite als **eigene Zeile unter dem festen Cross-Selling** statt als weiterer Reiter. Feste Cross-Sellings (Zubehör, passende Teile …) bleiben unverändert in ihren Reitern

# 1.17.0
- Neu: **„Kunden kauften auch“** aus den eigenen Bestellungen (Einstellungen → Karte „Kunden kauften auch“, Standard aus). Einmal täglich wird **vorab berechnet**, welche Artikel zusammen gekauft wurden (stornierte Bestellungen nicht, Varianten beim Hauptartikel), und je Artikel ein Shopware-Cross-Selling mit fester ID angelegt – die Produktseite lädt dadurch nichts zusätzlich nach. Einstellbar: Überschrift, Zeitraum (Standard 36 Monate), Mindestanzahl gemeinsamer Bestellungen, höchstens Artikel je Artikel, „Nie berücksichtigen“ (z. B. Pfand, Kaution). Sofort berechnen: `bin/console nova-search:also-bought`. Mit Nova Fahrzeugauswahl ab 1.17.0 nach Fahrzeug gefiltert

# 1.16.0
- Neu: **Treffer für andere Modelle.** Ist in der Fahrzeugauswahl ein Fahrzeug gewählt und findet das Suchfenster dafür nichts, sucht es ohne Fahrzeugfilter nach: „Für Ihr Fahrzeug „Acadiane“ keine Treffer für „42003“ – für andere Modelle gibt es 3 Treffer“, darunter die Treffer und ein Link „Fahrzeugauswahl aufheben und alle Treffer anzeigen“. Die Empfehlungen und Schwestershops entfallen dann. Braucht Nova Fahrzeugauswahl ab 1.16.0 (ohne sie bleibt alles wie bisher)
- Ein 0-Treffer-Begriff mit aktivem Fahrzeugfilter wird nur noch für die Claude-Auswertung vorgemerkt, wenn es auch für andere Modelle nichts gibt

# 1.15.0
- Sicherheit: **Claude bekommt nur noch Begriffe, die wirklich keine Treffer haben.** Bisher konnte ein Aufruf mit erfundener Trefferzahl 0 („bremse“, obwohl es Bremsenteile gibt) eine Claude-Umschreibung auslösen, die danach 30 Tage lang auf jede Suche nach dem Begriff angewendet wurde. Jetzt prüft der Hintergrundlauf jeden Begriff unmittelbar vor der Anfrage an Claude gegen die echte Produktsuche; Begriffe mit Treffern scheiden aus. Zusätzlich merkt der Beacon des Suchfensters einen Begriff nur noch vor, wenn der Server ihn kurz vorher selbst ohne Treffer ausgeliefert hat
- Sicherheit: Ist die Produktsuche bei einer Hintergrundprüfung gestört, gilt das nicht mehr als „0 Treffer“ – es wird nichts gelernt, gelöscht oder deaktiviert, der nächste Lauf prüft erneut (gelernte Korrekturen, 30-Tage-Prüfung, beliebte Begriffe, Ranking). Begriffe, die nur aus Stoppwörtern bestehen, zählen weiterhin als „keine Treffer“
- Leistung/Schutz: **Wortteile** halten die Abfragen im Suchwort-Verzeichnis eine Stunde im Objekt-Cache (je Sprache und Wortteil) und erweitern höchstens 4 Wörter je Suche – lange Zufallseingaben lösen keine Serie teurer Datenbank-Abfragen mehr aus. Neue Wörter aus dem Suchindex wirken spätestens nach einer Stunde
- Schutz: Ungecachte Anfragen an das Suchfenster sind je IP begrenzt (1200 je Stunde). Darüber gibt es weiter Treffer, aber nur die einfache Suche ohne Wortteile, Schwestershops, Kategorien und Empfehlungen – so sperrt auch ein falsch eingerichteter Proxy keine Besucher aus
- Sicherheit: **IPv6-Adressen zählen je /64-Netz** – alle Grenzen und Entdopplungen „je IP“ ließen sich bisher mit wechselnden Adressen aus dem eigenen Netz umgehen. Gleichzeitige Anfragen werden mit Shopwares Lock-Komponente exakt gezählt; im Cache und in Lock-Dateien steht nur ein Hash
- Sicherheit: Die Suchergebnisseite zählt Suchen jetzt mit denselben Grenzen je IP und Verkaufskanal wie das Suchfenster
- Rückmeldungen: höchstens 300 je Verkaufskanal und Stunde (bisher 1000) und Texte höchstens 10 je IP und Tag – weitere Bewertungen zählen, aber ohne Text
- „Teil anfragen“: Anfragen von fremden Websites werden abgelehnt (`Sec-Fetch-Site`), Limit je IPv6-/64-Netz; das versteckte Spam-Feld heißt nicht mehr „website“, damit das Autofill des Browsers es nicht befüllt und echte Anfragen verschluckt
- README: neuer Abschnitt **Missbrauchsschutz** mit Hinweis auf `TRUSTED_PROXIES` – hinter einem Proxy oder CDN ohne diese Einstellung teilen sich alle Besucher ein Budget, mit zu weiter Einstellung (`0.0.0.0/0`) kann jeder seine IP frei wählen
- Entwicklung: Unit-Tests für die reine Logik (`php phpunit.phar`, ohne Shopware)
- Bewusst unverändert: Die Admin-Auswertung „Ohne Treffer“ zählt weiter die vom Browser gemeldete Trefferzahl (wirkt nur in Statistik und CSV, nicht mehr auf Claude); Weiterleitungen auf fremde Domains bleiben erlaubt (nur mit Berechtigung „Einstellungen bearbeiten“); die Kaufzuordnung per Cookie wirkt nur noch auf geprüfte Produkte

# 1.14.1
- Suchfenster spricht Besucher jetzt durchgehend mit „Sie“ an („Was suchen Sie?“, Hinweis bei 0 Treffern)

# 1.14.0
- Neu: **Rückmeldung zum Suchergebnis** – unter den Treffern im Suchfenster und auf der Suchergebnisseite (auch bei 0 Treffern) steht „Gefällt Ihnen das Suchergebnis?“ mit Daumen hoch / Daumen runter. Nach „Daumen runter“ optional ein kurzer Text („Was haben Sie gesucht?“, max. 200 Zeichen), danach „Danke!“. Barrierearm, passend zum Theme, auch auf dem Handy
- Pro Verkaufskanal abschaltbar: *Konfigurieren → Rückmeldung zum Suchergebnis* (Standard an). Nach dem Update `bin/console theme:compile`
- Gespeichert werden Verkaufskanal, Suchbegriff, vom Server ermittelte Trefferzahl, Bewertung, Text, Quelle und Datum – keine IP-Adressen, Kunden- oder Sitzungsdaten; Löschung nach 365 Tagen, Deinstallation ohne „Daten behalten“ entfernt die Tabelle
- Sicherheit wie bei den Lernsignalen: nur mit Shop-Sitzung, von derselben Website, ohne Bots und nur als JSON; Grenzen je IP und Verkaufskanal; eine Bewertung je Besucher, Begriff und Tag; Text bereinigt und nur als reiner Text ausgegeben
- Auswertung: neuer Reiter „Rückmeldungen“ mit 👍/👎 je Begriff, Trefferzahl, Knöpfen „Synonym“/„Weiterleitung“, den Texten der Besucher mit „Löschen“ und CSV-Export (auch `nova-search:export --type=feedback`)
- Store-API: `POST /store-api/nova-search/feedback` für die Shop-App
- Datenschutz: Hinweis in der README ergänzt – der Text ist eine freie Eingabe und kann personenbezogene Daten enthalten

# 1.13.0
- Neu: **Wortteile** – Shopware findet ein Suchwort nur am Wortanfang oder -ende. „vergaser“ fand deshalb „Doppelvergaser“, aber nicht „Komplettsatz zur Überholung des Doppelvergasers“ (Genitiv). Jetzt finden Wörter ab 5 Buchstaben auch Wörter, die sie mittendrin enthalten. Diese Treffer stehen hinter den genauen
- Neu: Ein zusammengesetzter Suchbegriff ohne Treffer wird in zwei Teile zerlegt, die beide passen müssen: „vergasersatz“ → „vergaser“ + Wörter auf „…satz“. Der erste Teil muss ein Wort aus dem Shop sein, der zweite steht am Wortende, so entstehen keine Zufallstreffer wie „vergas“ + „ersatz“
- Synonyme profitieren davon ebenfalls. Abschaltbar unter *Konfigurieren → Wortteile*

# 1.12.0
- Sicherheit: **Tippfehler lernen abgesichert** – eine Korrektur zählt je Besucher (Sitzung und IP) und Tag nur einmal und wird erst übernommen, wenn sie an mindestens zwei verschiedenen Tagen beobachtet wurde und die stündliche Prüfung zeigt, dass der Begriff selbst nichts findet, die Korrektur aber Treffer hat. Bisher reichte ein einziger manipulierter Aufruf
- Bereits gelernte Korrekturen werden nach dem Update einmal neu geprüft (bis dahin inaktiv) und bei Nichtbestehen deaktiviert; gelernte Korrekturen laufen jetzt auch durch die 30-Tage-Prüfung
- Neu in der Auswertung („Ohne Treffer“): Liste aller gespeicherten Umschreibungen (Claude und gelernt) mit Knopf „Deaktivieren“
- Sicherheit: Lernsignale aus dem Suchfenster nur noch mit bestehender Shop-Sitzung, von derselben Website und ohne Bots; zusätzlich Grenzen je Client-IP und je Verkaufskanal (Symfony RateLimiter), auch für die Store-API
- Sicherheit: „Beliebte Suchanfragen“ nutzen eine serverseitig geprüfte Trefferzahl statt der Angabe aus dem Browser und verlangen Suchen an mindestens drei verschiedenen Tagen
- Sicherheit: Gelerntes Ranking und „Beliebt in der Suche“ berücksichtigen nur Produkte, die die Suche bei dem Begriff auch ohne Lernen findet; Klicks und Warenkorb zählen je IP, Begriff und Produkt einmal am Tag
- Claude-Warteschlange: neue Begriffe je IP begrenzt, Bots ausgeschlossen, häufig gesuchte Begriffe zuerst; Sofort-Auswertung auf der Suchergebnisseite höchstens dreimal je IP und Stunde
- Schwestershop-Suche: „nichts gefunden“ wird 10 Minuten gemerkt, Aufrufe je IP begrenzt
- Administration: API-Routen verlangen die Berechtigung „Einstellungen lesen“ bzw. „Einstellungen bearbeiten“
- Aufräumen: beobachtete Korrekturen und nie gelöste Begriffe nach 180 Tagen löschen; Deinstallation entfernt auch die Korrektur-Tabelle
- README: Datenschutz-Hinweise präzisiert (Suchbegriffe sind freie Eingaben, IP nur flüchtig im Cache)

# 1.11.0
- Neu: **Tippfehler lernen** – sucht ein Besucher „vergser“, klickt nichts und findet gleich danach mit „vergaser“ ein Produkt, merkt sich die Suche die Korrektur. Ab 2 Beobachtungen (einstellbar) wird „vergser“ automatisch als „vergaser“ gesucht. Nur bei kleinen Abweichungen in der Schreibweise mit denselben Zahlen
- Auswertung: Zwischenstände beim Tippen („ra“, „rah“, „rahmen“) zählen nicht mehr als eigene Suchen – nur der fertige Begriff

# 1.10.8
- Fehler behoben: Das Suchfenster brach mit Fehler 500 ab, wenn es 0 Treffer gab, aber passende Kategorien (z. B. „bremse“ bei einem Fahrzeug ohne Bremsenteile) – der Text „… Ergebnisse gefunden“ hatte keine Form für 0

# 1.10.7
- Neues Plugin-Icon im Nova-Stil (Erweiterungen → Meine Erweiterungen)
- Repository umbenannt in SW6-Nova-Suche – alte Adresse leitet weiter

# 1.10.6
- Gibt es für den Begriff eine Weiterleitung und keine Treffer, zeigt das Suchfenster nur den Link – ohne „Keine Treffer“, „Teil anfragen“, Empfehlungen und Schwestershop; der Begriff wird nicht für Claude vorgemerkt

# 1.10.5
- Suchen werden ehrlicher gezählt: Bots, Prefetch und automatische Abrufe zählen nicht mehr, derselbe Begriff zählt pro Sitzung höchstens einmal in 30 Minuten (auch Suchfenster + Enter nur einmal)
- Links in Schwestershops (Produktkarten, „Alle Treffer ansehen“, Hinweise auf andere Shops) öffnen sich in einem neuen Tab

# 1.10.4
- Hinweis zur Umschreibung steht direkt über den eigenen Treffern (unter den Schwestershop-Treffern), mit passendem Text: „Hier im Shop gibt es nichts zu … – ähnliche Treffer für …“

# 1.10.3
- Schwestershops werden auch gefragt, wenn die Treffer nur über eine Umschreibung kamen (z. B. „lichtmaschine cx“ → „lichtmaschine“); ihre Treffer stehen dann über den umgeschriebenen

# 1.10.2
- Startansicht ohne Highlights: beliebte Suchanfragen in bis zu 4 Spalten nebeneinander statt einer langen Liste – das Fenster wird deutlich niedriger

# 1.10.1
- Nummernsuche: Nummern mit Gruppen-Vorsatz (z. B. „281-281569“) sind auch über den hinteren Teil auffindbar („281569“, „28 15 69“); der Index baut sich nach dem Update automatisch neu auf

# 1.10.0
- „Teil anfragen“ direkt im Suchfenster: E-Mail oder Telefon genügt, Anfrage per Mail an den Shop, der Kunde bleibt in der Suche; Kontaktformular weiter als Link
- Neue Einstellungen: „Teil anfragen“ im Suchfenster, Empfänger für Anfragen
- Shopware-Modals (z. B. Datenschutzhinweis) erscheinen über dem Suchfenster

# 1.9.0
- Neu: Schwestershops – bei 0 Treffern Treffer aus anderen Verkaufskanälen derselben Installation, mit Link in den anderen Shop
- Neu: Hinweise – Wort im Suchbegriff (z. B. „t2“) → Hinweis mit Link, z. B. auf die Suche im anderen Shop; neuer Reiter unter Erweiterungen → Nova Suche
- Neu: Knopf „Teil anfragen“ bei 0 Treffern – Kontaktformular mit Betreff und Suchbegriff vorausgefüllt

# 1.8.0
- Neu: Suchbegriffe und Klicks aus CSV-Exporten eines bisherigen Suchdienstes übernehmen – Knopf „Daten importieren“ in der Auswertung bzw. bin/console nova-search:import-stats; Produkte über die Produktnummer im Link, jede Datei nur einmal

# 1.7.2
- Bestseller-Highlights zählen Bestellungen statt Stückzahl – Kleinteile in großer Menge (z. B. 100 Schrauben) drängen sich nicht mehr vor

# 1.7.1
- Neu: Schalter „Nur Produkte mit Bild“ für Aktuelle Highlights und Empfehlungen ohne Treffer (Standard: an)

# 1.7.0
- Neu: Synonyme und Weiterleitungen als eigene Listen unter „Erweiterungen → Nova Suche“ (Reiter neben der Auswertung) – Suche, Aktiv-Schalter, Bearbeiten, Löschen, Verkaufskanal je Eintrag
- Neu: CSV-Import (auch Exporte anderer Suchdienste) und CSV-Export
- Neu: „Ohne Treffer“ in der Auswertung mit Knöpfen „Synonym“ und „Weiterleitung“ zum direkten Beheben
- Bisherige Einträge aus den Textfeldern der Konfiguration werden beim Update übernommen; die Textfelder entfallen

# 1.6.0
- Neu: Menüpunkt „Erweiterungen → Nova Suche“ mit Auswertung – Kennzahlen mit Vergleich zum Vorzeitraum, Suchen pro Tag, Suchbegriffe, ohne Treffer (inkl. Claude-Umschreibung), geklickte Produkte, Claude-Kosten, CSV-Export und Knopf zu den Einstellungen
- Tageswerte je Suchbegriff und Produkt (nach 2 Jahren gelöscht)

# 1.5.0
- Neu: „Zuletzt gesucht“ als Chips in der Startansicht (einzeln entfernbar, „Alles löschen“; nur im Browser, mit Zustimmung)
- Neu: Aktuelle Highlights automatisch – Bestseller, beliebt in der Suche oder neu
- Neu: Eigenschaften als Filter im Suchfenster (z. B. Fahrzeugmodell)
- Neu: Produktkarten mit Bewertungssternen, „Derzeit nicht lieferbar“ und Button „In den Warenkorb“
- Neu: Bei 0 Treffern eigener Text je Shop und Produktempfehlungen
- Neu: Mindestanzahl Zeichen einstellbar
- „In den Warenkorb“ aus dem Suchfenster zählt fürs Lernen wie ein Klick

# 1.4.0
- Neu: Checkbox „Nur exakte Teilenummer“ im Suchfenster – zeigt ausschließlich Produkte mit genau dieser Nummer, sonst „Keine Teilenummer … gefunden“; bleibt für die Sitzung erhalten, gilt auch für Enter; Store-API-Parameter exactNumber
- Begriffe aus der Nummernsuche werden nicht mehr an Claude zur Umschreibung gegeben

# 1.3.0
- Neu: Nummernsuche – Artikel-, Hersteller-, EAN- und OE-Nummern (Zusatzfelder, Eigenschaften) unabhängig von Leerzeichen, Punkten, Bindestrichen und Schrägstrichen; auch über den Nummernanfang
- Nummern-Index wird beim Speichern von Produkten aktualisiert, komplett im stündlichen Lauf bzw. mit bin/console nova-search:numbers

# 1.2.0
- Neu: Synonyme (eine Gruppe pro Zeile) – gelten in Suchfenster, Suchergebnisseite und App; Mehrwortsuchen bleiben genau
- Neu: Weiterleitungen für Suchbegriffe (z. B. „kundenkonto“ → Konto) – Enter führt direkt zum Ziel, im Suchfenster erscheint ein Link, die Store-API liefert das Feld `redirect`
- Neu: Ausgeschlossene Produkte – Abverkauf ohne Bestand, Produkte, Kategorien, Tags oder Ja/Nein-Zusatzfeld
- README: Umstieg von einem externen Suchdienst

# 1.1.0
- Monatliches Kostenlimit für die Claude-Stufe (Standard 5 USD, 0 = aus) mit Warnschwelle (Standard 80 %)
- Verbrauch wird je Monat und Modell aus den gemeldeten Tokens berechnet und gespeichert
- Vor jedem Aufruf wird geprüft, ob die Höchstkosten noch ins Restbudget passen; bei erreichtem Limit bleiben Begriffe offen
- Neuer Befehl bin/console nova-search:claude-usage, Export-Typ claude-usage

# 1.0.0
- Erste Version: Suchfenster mit Bildern, Filtern (Marken, Preis), Sortierung und automatischem Nachladen
- Lernt aus Suchen, Klicks, Warenkorb und Käufen (ohne personenbezogene Daten)
- Beliebte Suchanfragen automatisch, „Zuletzt angesehen“ in der Startansicht
- Claude (Haiku 5.5) verbessert Suchbegriffe ohne Treffer dauerhaft – jede Anfrage nur einmal
- Store-API für Apps (Suche, beliebte Suchanfragen, Tracking)
- Export der Suchdaten als CSV: bin/console nova-search:export
- Das Suchfenster ist nach der Installation aus und wird pro Verkaufskanal eingeschaltet
