let miBiblioteca = [
  {
    titulo: "Cien años de soledad",
    autor: "Gabriel García Márquez",
    publicacion: 1967,
    generos: ["Realismo mágico", "Novela"],
    paginas: 496,
  },
  {
    titulo: "El Señor de los Anillos",
    autor: "J.R.R. Tolkien",
    publicacion: 1954,
    generos: ["Fantasía", "Aventura"],
    paginas: 1178,
  },
  {
    titulo: "1984",
    autor: "George Orwell",
    publicacion: 1949,
    generos: ["Ciencia ficción", "Distopía"],
    paginas: 328,
  },
  {
    titulo: "Un mundo feliz",
    autor: "Aldoux Huxley",
    publicacion: 1932,
    generos: ["Ciencia ficción", "Distopía"],
    paginas: 256,
  },
];
const almacenarBiblioteca=(libros)=>{
  if(localStorage.getItem('biblioteca')){
    let biblioStr=localStorage.getItem('biblioteca');
    let biblioArr=JSON.parse(biblioStr);
    console.log(biblioArr.length)

  }else{
    localStorage.setItem('biblioteca',JSON.stringify(libros))
  }
}
const autenticacion=()=>{
  let usuario=prompt("Introduce tu nombre");
  if(localStorage.getItem(usuario)){
    obtenerLibrosPreferidos(usuario);
  }else{
    let preferencia=prompt("Introduce tu preferencia de género de libro");
    localStorage.setItem(usuario,preferencia);
  }
}
const obtenerLibrosPreferidos=(usuario)=>{
  const librosStr=localStorage.getItem('biblioteca');
  const librosArr=JSON.parse(librosStr);
  let preferencia=localStorage.getItem(usuario);
  let cadenaLibros="";
  librosArr.forEach((libro)=>{
    if(libro.generos.includes(preferencia)){
        cadenaLibros+=`<p>${libro.titulo}</p>`;
    }
  })
  document.body.innerHTML+=cadenaLibros;
}
almacenarBiblioteca(miBiblioteca)
autenticacion();