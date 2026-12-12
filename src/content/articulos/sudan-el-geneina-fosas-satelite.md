---
titulo: "El Geneina: buscar desde el espacio las fosas de una masacre en Darfur"
bajada: "Entre abril y noviembre de 2023, miles de personas masalit fueron asesinadas en esta ciudad del oeste de Sudán y enterradas deprisa. Un equipo de geomática forense intentó ver esos entierros con imágenes satelitales abiertas. Con lo que hay disponible gratis, no se puede, y medirlo también es un resultado."
seccion: derechos
autor: gonzalo-escobar-arevalo
fecha: 2026-12-12
fechaIncorporacion: 2026-12-12
portada: /uploads/el-geneina-localizacion.png
creditoPortada: "Ubicación de El Geneina, Darfur Occidental (Sudán). Mapa: GEOGES"
etiquetas: [Sudán, Darfur, Derechos humanos, Geomática forense, Satélites]
---

El Geneina es la capital de Darfur Occidental, en Sudán, a pocos kilómetros de la frontera con Chad. Allí, entre abril y noviembre de 2023, en plena guerra entre el ejército sudanés y las Fuerzas de Apoyo Rápido (RSF), la población masalit sufrió una ola de asesinatos que Human Rights Watch calificó como limpieza étnica y crímenes de lesa humanidad en su informe de mayo de 2024, *«The Massalit Will Not Come Home»*. Un informe del Panel de Expertos de la ONU sobre Sudán, de enero de 2024, citó estimaciones de entre 10.000 y 15.000 muertos en la ciudad.

Los muertos se enterraron rápido: en los cementerios de la ciudad, que según Human Rights Watch crecieron con filas nuevas en al menos seis de ellos, y en fosas improvisadas. La Oficina del Alto Comisionado de la ONU para los Derechos Humanos informó en julio de 2023 de una fosa común en un lugar abierto llamado Turab al-Ahmar («Tierra Roja»), al noroeste de la ciudad, donde se enterraron al menos 87 cuerpos el 20 y el 21 de junio.

Ninguna de esas organizaciones publica las coordenadas de los entierros. Es una decisión razonable: proteger los sitios y a los testigos. Pero deja una pregunta abierta para quien trabaja con satélites. ¿Se pueden ver esos entierros desde el espacio, con las imágenes que cualquiera puede descargar gratis?

## Cinco pruebas, cinco resultados negativos

GEOGES, una consultora chilena de análisis geoespacial de la que forma parte el autor de esta nota, puso a prueba esa pregunta en diciembre de 2026 como proyecto beta de investigación, sin fines comerciales. Como no se conoce la posición de cada fosa, la unidad de estudio fue el cementerio completo: 17 cementerios de El Geneina registrados en OpenStreetMap, cada uno comparado con 499 terrenos de la misma forma y tamaño, elegidos al azar en suelo abierto.

Antes de calcular cada resultado, el método se escribió y se selló con una huella digital anclada en la cadena de bloques de bitcoin mediante OpenTimestamps. Así queda constancia de que las reglas no se cambiaron después de ver los datos.

Los resultados:

- **Imágenes hiperespectrales EMIT** (NASA, 60 metros por píxel, 285 bandas): los cementerios no cambiaron más que sus terrenos de comparación entre enero de 2023 y diciembre de 2024.
- **Sentinel-2 en temporada de lluvias** (Copernicus, 10 metros): en 2023 los cementerios destacaron mucho, pero también en 2022, antes de la violencia, y en 2019, 2020, 2021 y 2025. Lo que se ve es cómo reverdece un cementerio, no lo que se enterró en él.
- **Comparación entre años corregida por lluvia**: 2023 no se separa de lo normal.
- **Estación seca con índices de suelo desnudo**: tampoco hay diferencia.
- **Radar Sentinel-1**, que mide rugosidad y humedad del suelo a través de las nubes: negativo.

## Por qué un negativo también informa

La parte más útil del trabajo fue medir si las pruebas *podían* ver algo. Se agregó a los datos reales tierra removida simulada, de 250 a 8.000 metros cuadrados por cementerio, para saber si el método la habría detectado. Nunca la detectó. En el Sahel seco casi todo el terreno ya es suelo desnudo, y la tierra recién removida se parece demasiado al suelo de alrededor.

Dicho de otro modo: un resultado negativo aquí no significa que no haya entierros. Significa que con imágenes de 10 a 60 metros no se pueden ver. Una fosa común como la de Turab al-Ahmar ocupa pocas decenas de metros cuadrados; un solo píxel de EMIT cubre 3.600.

## Qué haría falta

Para separar las filas nuevas de cada cementerio se necesitan imágenes de menos de un metro de resolución, como las de los satélites comerciales WorldView, Pléiades Neo o SkySat. Existen imágenes de archivo de El Geneina de 2023, pero son de pago o se entregan a través de programas para medios y organizaciones de derechos humanos.

También harían falta las ubicaciones de los cementerios documentados por Human Rights Watch y el Laboratorio de Investigación Humanitaria de la Universidad de Yale, compartidas bajo resguardo, y socios locales que conozcan el terreno, con protocolos de seguridad para ellos.

Kitus seguirá el caso. La investigación no publica la posición de ninguna fosa ni identifica a víctimas ni testigos.

**Fuentes:** Human Rights Watch (2024), *«The Massalit Will Not Come Home»: Ethnic Cleansing and Crimes Against Humanity in El Geneina, West Darfur*; Oficina del Alto Comisionado de la ONU para los Derechos Humanos (13 de julio de 2023); Panel de Expertos de la ONU sobre Sudán (enero de 2024); NASA EMIT; Copernicus Sentinel-1 y Sentinel-2; © colaboradores de OpenStreetMap; GEOGES, «El Geneina: lo que el satélite puede ver, y lo que no» (proyecto beta, diciembre de 2026).
