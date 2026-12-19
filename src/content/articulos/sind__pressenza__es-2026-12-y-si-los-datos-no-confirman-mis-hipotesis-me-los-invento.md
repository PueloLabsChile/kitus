---
titulo: "Y si los datos no confirman mis hipótesis, me los invento…"
bajada: "Por Enrique Dans(https://www.enriquedans.com/curriculum)"
seccion: internacional
autor: medios-aliados
fecha: 2026-12-19
fechaIncorporacion: 2026-12-19T15:36:46.041Z
etiquetas: ["Pressenza"]
portada: "/uploads/sind-pressenza-19uxku1.webp"
creditoPortada: "Foto: Pressenza"
origen: sindicada
firma: "Redacción España"
fuente: "Pressenza"
fuenteUrl: "https://www.pressenza.com/es/"
original: "https://www.pressenza.com/es/2026/12/y-si-los-datos-no-confirman-mis-hipotesis-me-los-invento/"
licencia: "CC BY 4.0"
licenciaUrl: "https://creativecommons.org/licenses/by/4.0/deed.es"
---
> La ciencia se rompe cuando sus datos son mentira. Enrique Dans explica cómo la inteligencia artificial permitió detectar cientos de artículos con datos falsos, cifras fabricadas por un generador de números aleatorios, del cáncer al alzhéimer, varios en revistas prestigiosas. Lo reproducimos porque la integridad científica también es asunto humanista. Si los datos no confirman la hipótesis, no se inventan, se publican y se revisan.

Por [Enrique Dans](https://www.enriquedans.com/curriculum)

En un artículo sobre la esclerosis lateral amiotrófica publicado en Nature Communications, una de las gráficas reflejaba números generados al azar. Según la explicación del investigador Ole Kiehn, [alguien del equipo había sobrescrito por error los datos reales con los que había generado para preparar la figura](https://www.nytimes.com/2026/12/15/science/ai-science-fraud-errors.html). A mí, francamente, me parece que si una revista publica una gráfica como resultado de un experimento, lo mínimo que se puede pedir es que quien la firma pueda volver a generarla con los datos originales.

El caso salió a la luz porque [Blacklight Science examinó los datos de más de un millón de artículos](https://blacklight.science/posts/papers-report-rng-data/) y encontró quinientos en los que algunas de las cifras presentadas como mediciones coincidían con secuencias aleatorias generadas por ordenador (un generador de números pseudoaleatorios devuelve la misma secuencia cada vez que parte del mismo número, [por muy aleatoria que parezca](https://engineering.mit.edu/ask-an-engineer/can-a-computer-generate-a-truly-random-number)). La búsqueda de coincidencias se hizo con código convencional, cribando las alertas con Claude. Otro investigador, Dan Elton, [encontró unos 380 artículos con indicios similares](https://www.smithsonianmag.com/smart-news/a-startup-founder-used-ai-to-identify-500-scienific-papers-that-may-have-relied-on-made-up-data-including-one-by-a-nobel-laureate-180990063/), de los que 147 ya estaban en la lista de Blacklight.

Entre los casos identificados por Elton hay [un metaanálisis sobre un tratamiento para el cáncer de hígado](https://moreisdifferent.blog/p/detecting-random-number-generator) en el que varias columnas de la tabla que describía los cuarenta estudios supuestamente incluidos se podían reproducir con un generador de números aleatorios. Ninguno de los cuarenta estudios citados aparecía en la bibliografía, porque eran simples alucinaciones. La revista [retiró el artículo](https://www.frontiersin.org/journals/nuclear-medicine/articles/10.3389/fnume.2026.2083326/full) después de que los autores no fuesen capaces de aportar ni los datos originales, ni una explicación mínimamente satisfactoria. Simplemente, los datos eran de pega.

> Estamos heredando una situación que nació con el origen de unos chatbots orientados al mercado de consumo: con el fin de lograr posicionar a herramientas como ChatGPT o Claude como virales, para poder así obtener más datos para su entrenamiento, se buscó que ofreciesen una impresión de omnisciencia (lo sé todo y jamás respondo “no lo sé”, aunque las correlaciones que use para obtener la respuesta sean una basura, porque mi función de recompensa no lo premia), y que, además, intentasen siempre dar la razón al usuario ( sicofancia ). Ahora, simplemente, estamos pagando esos errores.

Desde 2023 tenemos perfectamente claro que se le puede pedir a ChatGPT que fabrique datos a la medida de una hipótesis, porque [unos oftalmólogos lo hicieron como experimento](https://pubmed.ncbi.nlm.nih.gov/37943569/). Sergei Pond, de Temple University, plantea otra posibilidad para algunos de los casos actuales: alguien le pide a un *chatbot* que dibuje una gráfica con datos reales y da por buena la figura, sin darse cuenta de que el programa se ha inventado los números. De momento es una hipótesis: ahora toca averiguar, investigando cada caso, si hubo un descuido, una simulación sin declarar o una decisión consciente de engañar. Una gráfica puede corregirse si se conservan las mediciones y, al repetir el análisis, las conclusiones se sostienen. Pero claro, si todo el resultado dependía de números inventados, el problema sigue siendo grave aunque nadie tuviera intención de engañar.

[Casey Handmer hizo algo parecido con las imágenes de estudios sobre el alzhéimer](https://science.caseyhandmer.com/alzheimers/) y se encontró con imágenes repetidas en trabajos de diecisiete de los doscientos grupos que examinó. En algunos casos, la misma imagen aparecía como prueba de dos experimentos distintos. A partir de ahí toca mirar los originales y hablar seriamente con quienes hicieron el trabajo.

Me parece especialmente revelador que [muchas alertas procedan de revistas que sí piden a sus autores que compartan los datos](https://cen.acs.org/policy/publishing/Randomly-generated-numbers-reported-data/104/web/2026/12). Son las revistas en las que este tipo de problemas se han podido investigar. Si de esto sale alguna lección para mi gremio, espero que sea que publicar los datos y el código, dar tiempo para revisarlos y reconocer el trabajo de quien reproduce un resultado importa tanto como la métrica que nos lleva a intentar desesperadamente añadir otro *paper* al currículum. La transparencia y los [datos abiertos](https://en.wikipedia.org/wiki/Open_data) es fundamental. ¿Cuánto vale un artículo si nadie puede comprobar de dónde salieron sus números?

*Contenido también disponible en inglés “[Don’t worry if the data doesn’t add up: we can make it fit later on](https://medium.com/enrique-dans/dont-worry-if-the-data-doesn-t-add-up-we-can-make-it-fit-later-on-98799bd8b87e?sk=f2b4398c08ba893c488a32954fa05315)**”*

[Redacción España](https://www.pressenza.com/es/author/redaccion-espana/)

---

*Publicado originalmente en [Pressenza](https://www.pressenza.com/es/2026/12/y-si-los-datos-no-confirman-mis-hipotesis-me-los-invento/) el 19 de diciembre de 2026. Reproducido por Kitus bajo licencia [CC BY 4.0](https://creativecommons.org/licenses/by/4.0/deed.es). El texto no fue modificado.*
