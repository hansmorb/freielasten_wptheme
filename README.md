# freielasten_wptheme

Freie Lasten Theme 0.7 auf den Schultern des Neve Themes

## Hinweis: Artikel-Metadaten kommen jetzt von cb-vehicles

Die früheren ACF-Item-Templates (`inc/Templates`) und die Ausgabe über
`commonsbooking_before_item-single` wurden entfernt. Die Anzeige der
Artikel-Metadaten übernimmt das Plugin **CommonsBooking – Vehicles
(`cb-vehicles`)**.

Felder, die es in `cb-vehicles` nicht gibt (z. B. Beschreibungstexte,
Motordetails, Förderlogos), werden über den CommonsBooking-Filter
`commonsbooking_custom_metadata` registriert. Die alten Meta-Keys bleiben
erhalten und sind im Backend weiter bearbeitbar.

## Funktionen:

   -Artikelseiten (cb_items) werden von `cb-vehicles` gerendert

   -Automatische Post Grids die im Kontext der Artikel dazu kompatible Artikel anzeigen (nutzt die Kupplungs-Metadaten von `cb-vehicles`)

   -Automatische Post Grids für Location Seiten mit Kategorien

   -Zusätzlicher Menüpunkt der dynamisch nach der Taxonomie der Artikel und Standorte Menüpunkte auffüllen kann

   -Menüpunkte können mit Color Picker und Icons verschönert werden

   -Einige kleinere UM Anpassungen

   -Anzeigen des aktuellen Jahrs im Footer

Nutzt Plugins: Commonsbooking, CommonsBooking – Vehicles (`cb-vehicles`), ACF Pro (nur noch für Menü-, Options- und Seiten-Metadaten), ACF Extended, ACF: Font Awesome, ACF Tab & Accordion Titel Icons, Ultimate Member

### functions.php

Die erste Datei die geladen wird, von da aus wird mit require_once jede Funktion des Child Themes einzeln geladen. Praktisch ist alles modular, Dateien können also durch Auskommentieren des jeweiligen includes auch ausgenommen werden. Die jeweiligen Abhängigkeiten sind in den Modulen selber definiert.
In der Functions.php wird auch der svg-loader geladen (https://github.com/shubhamjain/svg-loader) , damit können die SVG Icons "on the fly" eingefärbt werden, sobald sie geladen wurden.

### inc/cb_meta_compat.php

Kleine Kompatibilitätsschicht für die Metadaten, die das Theme noch selbst
benötigt: Form-Factor, Kupplungen und Item-Icon für das Menü sowie die
Kupplungs-Abfragen der Shortcodes. Die Kupplungen werden ausschließlich aus
`_cbvehicles_hitches` gelesen; für den Form-Factor dient die Kategorie als
Fallback, wenn noch keine cb-vehicles-Metadaten vorhanden sind.

### inc/cb_custom_metadata.php

Registriert die Item-Felder, die es in `cb-vehicles` nicht gibt, über den
CommonsBooking-Filter `commonsbooking_custom_metadata`. Die Feld-IDs entsprechen
den alten ACF-Feldnamen, damit die vorhandenen Werte unverändert weiterverwendet
werden können.

### inc/AdminOptions.php

Fügt das "Freie LASTEN Optionen" Feld im Dashboard hinzu

### inc/QueryFunctions.php

Verschiedene Custom Abfragefunktionen (z.B. um alle Räder mit passenden Kupplung zu finden), von verschiedenen Modulen genutzt

### inc/Shortcodes.php

Fügt SHortcodes cb_itemgallery, cb_postgrid und cb_locationcats hinzu. Die Funktionen zur Generierung der PostGrid und ItemGallery liegen im "View" Ordner.

#### cb_postgrid
* Eine Liste mit Artikelbildern wird angezeigt (2xn Format). 
* Parameter:
* * itemcat=''
* * * Kategorieslug der anzuzeigenden Items
* * locationcat=''
* * * Kategorieslug der Location, an denen die Items sein sollen
* * class=''
* * * CSS Klasse, die dem Postgrid zugewiesen werden soll
* * hidedefault=true
* * * Wenn true gesetzt wird, dann werden die Metadaten (availability table, kurztext des Standorts) erst bei einem hover angezeigt
* * sortbyavailability=true
* * * Wenn true gesetzt, dann wird der am nächsten buchbare ARtikel an erster Stelle angezeigt
* * kupplung=''
* * * Wenn true gesetzt, werden nur Artikel mit entsprechender Kupplung angezeigt
* * mobile=true
* * * wenn true gesetzt, dann wird die PostGrid auch auf Handys angezeigt, ansonsten wird sie bei Handy nicht angezeigt

#### cb_itemgallery
* Eine durchklickbare Galerie von Artikel wird angezeigt
* Parameter:
* * itemcat=''
* * * Kategorieslug der anzuzeigenden Items
* * locationcat=''
* * * Kategorieslug der Location, an denen die Items sein sollen
* * class=''
* * * CSS Klasse, die dem Postgrid zugewiesen werden soll
* * hidedefault=true
* * * Wenn true gesetzt wird, dann werden die Metadaten (availability table, kurztext des Standorts) erst bei einem hover angezeigt
* * sortbyavailability=true
* * * Wenn true gesetzt, dann wird der am nächsten buchbare ARtikel an erster Stelle angezeigt
* * mobile=true
* * * wenn true gesetzt, dann wird die PostGrid auch auf Handys angezeigt, ansonsten wird sie bei Handy nicht angezeigt

#### cb_locationcats

* Gibt eine Linkliste mit Standortkategorien, an denen Artikel stehen zurück (z.B. Ebsdorfergrund, Fronhausen, Gladenbach, Kirchhain, Landkreis Marburg-Biedenkopf, Lohra, Marburg, Rauschenberg, Weimar)
* Parameter:
* * itemcat=''
* * * Kategorieslug der Items, die auf Standortkategorien gecheckt werden sollen

### inc/acf_field_groups.php

Enthält nur noch die ACF-Feldgruppen für Menü, Optionsseite, Seiten-Meta und die
Autor*innen-Anweisungen. Die früheren Item-Feldgruppen (Lastenrad, Anhänger,
Inklusionsrad, Zubehör) wurden entfernt; diese Felder werden jetzt von
`cb-vehicles` bzw. `cb_custom_metadata.php` verwaltet.

### inc/custom_menu.php

Baut das Ausleihmenü aus den ACF-Menüfeldern. Die einzelnen Artikelzeilen nutzen
jetzt die neuen Metadaten von `cb-vehicles`: `data-cb-vehicle-form-factor`,
`data-cb-vehicle-hitches` und die CSS-Klasse
`cb-vehicle-form-factor-<form_factor>`. Das Icon kommt weiterhin aus dem
Custom-Metadata-Feld `icon`.
