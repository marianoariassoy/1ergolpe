import { Helmet } from 'react-helmet'
import { useEffect } from 'react'
import { Link } from 'react-router-dom'
import { Fade } from 'react-slideshow-image'
import 'react-slideshow-image/dist/styles.css'

const Welcome = () => {
  useEffect(() => {
    const nav = document.querySelector('.navbar')
    nav.classList.remove('backdrop-blur-md')
    return () => {
      nav.classList.add('backdrop-blur-md')
    }
  }, [])

  const properties = {
    arrows: false,
    transitionDuration: 1000,
    duration: 3000,
    pauseOnHover: false,
    autoplay: true,
    indicators: false
  }

  return (
    <section className='fade-in m-auto max-w-lg flex justify-center items-center text-center h-full'>
      <div className='flex flex-col'>
        <div className='text-xl lg:text-2xl flex flex-col gap-y-4 cursor-pointer transition-colors mx-6'>
          <Link
            to={`/home/tenis`}
            className='flex items-center justify-center gap-x-2 font-bold bg-orange-400/90 rounded-2xl px-4 py-3 text-white w-80'
          >
            <div className='h-10 aspect-square rounded-full overflow-auto'>
              <img
                src='/assets/logos/1ergolpe.jpg'
                className='object-cover object-center w-full'
                alt='Logo Caza y Pesca'
              />
            </div>
            Tenis
          </Link>
          <Link
            to={`/home/padel`}
            className='flex items-center justify-center gap-x-2 font-bold bg-blue-500/90 rounded-2xl px-4 py-3 text-white w-80'
          >
            <div className='h-10 aspect-square rounded-full overflow-auto'>
              <img
                src='/assets/logos/1ergolpe.jpg'
                className='object-cover object-center w-full'
                alt='Logo Caza y Pesca'
              />
            </div>
            Pádel
          </Link>
        </div>

        <div className='absolute top-0 left-0 w-screen h-screen bg-black/30 -z-10  '></div>

        <div className='absolute top-0 left-0 h-screen w-screen opacity-70 -z-10'>
          <Fade {...properties}>
            <img
              src='/assets/images/tenis.jpg'
              alt='background'
              className='object-center -z-20 saturate-80 h-screen w-screen  object-cover fade-in'
            />
            <img
              src='/assets/images/padel.jpg'
              alt='background'
              className='object-center -z-20 saturate-80 h-screen w-screen  object-cover fade-in'
            />
          </Fade>
        </div>
      </div>

      <Helmet>
        <title>PrimerGolpe Tenis</title>
      </Helmet>
    </section>
  )
}

export default Welcome
