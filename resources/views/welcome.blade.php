<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>ÑAÑAÑAÑA</title>


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
          rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-8fluid">
            <a class="navbar-brand" href="">Cafetis67</a>
            <a class="navbar-brand" href="{{ url('/generarPedido') }}">Ordenar</a>
        </div>
    </nav>


<div class="container mt-4">
    <!-- @yield('titulo') -->
     <h1>Cafetis67</h1>
     <h3>La mejor cafeteria en todo el 5AMP.</h3>
    <!-- @yield('contenido') -->
     <!-- Menú -->
    <section id="menu">
      <div class="container">
        <h2 class="display-6 fw-bold mb-2">Menú</h2>
        <p class="mb-4">Rico menú, el mejor de todo el mirador.</p>


   
                <div class="item d-flex align-items-center gap-3">
                    <img src="{{ asset('img/huevos.jpg') }}" alt="Huevos"
                     class="rounded-3 flex-shrink-0"
                     style="width: 200px; height: 200px; object-fit: cover;">


                     <div class="flex-grow-1">
                        <h1>Huevos Estrellados.</h1>
                        <p>Dos huevos estrellados, bañados en salsa de durazno jumex 0 azucares y sulfatos no recomendados en niños, acompañado de frijolitos.</p>
                     </div><span class="precio">$99.9999999</span></div>




                     <div class="item d-flex align-items-center gap-3">
                    <img src="{{ asset('img/molletes.jpg') }}" alt="molletes"
                     class="rounded-3 flex-shrink-0"
                     style="width: 200px; height: 200px; object-fit: cover;">


                     <div class="flex-grow-1">
                        <h1>Molletes.</h1>
                        <p>Dos molletes gourmet hecho con frijoles del patio de doña lupita, con queso de burra, y uñas de chiwis para más sabor.</p>
                     </div><span class="precio">$67.67676767</span></div>




                     <div class="item d-flex align-items-center gap-3">
                    <img src="{{ asset('img/sandwich.jpg') }}" alt="sandwich"
                     class="rounded-3 flex-shrink-0"
                     style="width: 200px; height: 200px; object-fit: cover;">


                     <div class="flex-grow-1">
                        <h1>Sándwich de Jamón.</h1>
                        <p>Un shanguish al estilo de Yugoslavia, hecho con jamón de mocoritenses y queso añejo del fondo del refrigerador de Mary Dominguez.</p>
                     </div><span class="precio">$107.2324</span></div>




                     <div class="item d-flex align-items-center gap-3">
                    <img src="{{ asset('img/tacosBis.jpg') }}" alt="tacosBis"
                     class="rounded-3 flex-shrink-0"
                     style="width: 200px; height: 200px; object-fit: cover;">


                     <div class="flex-grow-1">
                        <h1>Tacos de Bistec en salsa roja.</h1>
                        <p>Deliciosos tacos de bistec, con carne fresca de los hijos de la lichi, con salsa de tomates cultivados por Lucy Villarreal.</p>
                     </div><span class="precio">$49.0000000001
                     </span></div>




                     <div class="item d-flex align-items-center gap-3">
                    <img src="{{ asset('img/tostadas.jpg') }}" alt="Tostadas"
                     class="rounded-3 flex-shrink-0"
                     style="width: 200px; height: 200px; object-fit: cover;">


                     <div class="flex-grow-1">
                        <h1>Tostadas.</h1>
                        <p>Tostadas con carne deshebrada de perro, salsas hechas de saborizantes industriales, grasas trans, sulfatos no recomendados en niños, y sustancias de dudosa procedencia.</p>
                     </div><span class="precio">$30</span></div>


            <div class="container" style="height: 100px;">
                </div>

          </div>
        </div>
      </div>
    </section>
</form>






</div>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
  integrity="sha384-MrcW6ZMFY1zcLA8N1+NtUVF0sA7MsXsP1UyJoMpYLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  </body>
  </html>
