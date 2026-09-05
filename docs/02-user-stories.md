# User Stories

## US01 - Registreren

Als nieuwe student wil ik een account kunnen registreren zodat ik toegang kan krijgen tot het lesplatform.

Prioriteit: Must
Tijdsindicatie: 1,5 uur

Acceptatiecriteria:

- De gebruiker kan een naam, e-mailadres en wachtwoord invullen.
- Het e-mailadres moet geldig zijn.
- Een bestaand e-mailadres kan niet opnieuw worden geregistreerd.
- Het wachtwoord moet minimaal 8 tekens bevatten.
- Het wachtwoord moet twee keer hetzelfde worden ingevuld.
- Het wachtwoord wordt niet leesbaar opgeslagen in de database.
- De gebruiker moet de algemene voorwaarden accepteren.
- Na succesvolle registratie krijgt de gebruiker een duidelijke bevestiging.


## US02 Inloggen en uitloggen

Als gebruiker wil ik kunnen inloggen en uitloggen zodat ik veilig gebruik kan maken van mijn account.

Prioriteit: Must have
Tijdsindicatie: 2 uur

Acceptatiecriteria:

De gebruiker kan inloggen met e-mail en wachtwoord.
Bij verkeerde gegevens komt er een foutmelding.
Na het inloggen wordt de gebruiker doorgestuurd naar het lessenoverzicht.
De gebruiker kan uitloggen en de sessie wordt dan gestopt.

## US03 Lessenoverzicht bekijken

Als gebruiker wil ik een overzicht van de lessen kunnen zien zodat ik makkelijk een les kan kiezen.

Prioriteit: Must have
Tijdsindicatie: 1,5 uur

Acceptatiecriteria:

De lessen worden uit de database gehaald.
De titel van iedere les wordt weergegeven.
De gebruiker kan vanuit het overzicht een les openen.
Als er geen lessen zijn wordt dit aangegeven.

## US04 Lesdetails bekijken

Als gebruiker wil ik een les kunnen openen zodat ik de volledige inhoud van de les kan bekijken.

Prioriteit: Must have
Tijdsindicatie: 1,5 uur

Acceptatiecriteria:

De titel en inhoud van de les worden weergegeven.
De juiste les wordt uit de database gehaald.
De gebruiker kan terug naar het lessenoverzicht.
Als een les niet bestaat wordt een foutmelding getoond.

## US05 Lessen beheren als docent

Als docent wil ik lessen kunnen toevoegen, aanpassen en verwijderen zodat ik het lesmateriaal kan beheren.

Prioriteit: Must have
Tijdsindicatie: 3 uur

Acceptatiecriteria:

Alleen een docent kan lessen beheren.
Een docent kan een nieuwe les toevoegen.
Een docent kan een bestaande les aanpassen.
Een docent kan een les verwijderen.
Titel en inhoud mogen niet leeg zijn.
De wijzigingen worden opgeslagen in de database.

## US06 Opmerkingen plaatsen bij lessen

Als gebruiker wil ik een opmerking bij een les kunnen plaatsen zodat ik een vraag of reactie kan achterlaten.

Prioriteit: Should have
Tijdsindicatie: 2 uur

Acceptatiecriteria:

Alleen ingelogde gebruikers kunnen een opmerking plaatsen.
Een opmerking hoort bij een specifieke les.
Een lege opmerking kan niet worden geplaatst.
De naam van de gebruiker wordt bij de opmerking weergegeven.
De opmerking wordt opgeslagen in de database.

## US07 Informatiekanaal bekijken

Als gebruiker wil ik informatieberichten kunnen bekijken zodat ik op de hoogte blijf van belangrijke informatie.

Prioriteit: Should have
Tijdsindicatie: 1 uur

Acceptatiecriteria:

De gebruiker kan het informatiekanaal openen.
De berichten worden uit de database gehaald.
De titel, inhoud en datum worden weergegeven.
Nieuwe berichten staan bovenaan.

## US08 Informatieberichten beheren als docent

Als docent wil ik informatieberichten kunnen toevoegen, aanpassen en verwijderen zodat ik gebruikers informatie kan geven.

Prioriteit: Should have
Tijdsindicatie: 2 uur

Acceptatiecriteria:

Alleen een docent kan berichten beheren.
Een docent kan berichten toevoegen.
Een docent kan berichten aanpassen.
Een docent kan berichten verwijderen.
De wijzigingen worden opgeslagen in de database.

## US09 - Algemene voorwaarden bekijken en accepteren

Als nieuwe gebruiker
wil ik de algemene voorwaarden kunnen bekijken en accepteren
zodat ik weet welke regels gelden voor het gebruik van het lesplatform.

Prioriteit: Must
Tijdsindicatie: 0,5 uur

Acceptatiecriteria:

- De algemene voorwaarden zijn via de registratiepagina te bekijken.
- Registreren is niet mogelijk zonder de voorwaarden te accepteren.
- De acceptatie wordt opgeslagen in de database.
