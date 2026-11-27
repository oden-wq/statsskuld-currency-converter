# Valutaomvandlare från Statsskuld

Installera ZIP-filen från GitHub Releases via **Tillägg → Lägg till nytt → Ladda upp tillägg**. Aktivera tillägget och slå på kurstjänsten under **Inställningar → Statsskuld Currency**.

Lägg in ett kortkodsblock:

```text
[statsskuld_currency language="sv" from="EUR" to="SEK" amount="250"]
```

## Anpassa

- `language`: `sv` eller `en`.
- `from` och `to`: valfria tillgängliga valutakoder, exempelvis USD och EUR.
- `amount`: startbelopp.
- `theme`: `light` eller `dark`.
- `accent`: hex-färg, exempelvis `#166534` eller `#e7c775`.
- `radius`: hörnradie från 0 till 40 pixlar.

Flera omvandlare kan visas på samma sida med olika inställningar. Källänken till Statsskuld är valfri och aktiveras i inställningarna.

Kurserna kommer via Statsskuld. Bara valutor med giltig kurs på det visade datumet erbjuds. Bankavgifter och valutapåslag ingår inte. Besökarens belopp beräknas lokalt i webbläsaren och skickas inte till kurstjänsten.
