import { Helmet } from 'react-helmet'
import { useEffect } from 'react'
import { Link } from 'react-router-dom'

const Welcome = () => {
  useEffect(() => {
    const nav = document.querySelector('.navbar')
    nav.classList.remove('backdrop-blur-md')
    return () => {
      nav.classList.add('backdrop-blur-md')
    }
  }, [])

  return (
    <section className='fade-in m-auto max-w-lg flex justify-center items-center text-center h-full'>
      <div className='flex flex-col'>
        <div className='text-4xl lg:text-5xl flex flex-col gap-y-4 cursor-pointer transition-colors mx-6'>
          <Link
            to={`/home/tenis`}
            className='italic font-black  pb-6'
          >
            TENIS
          </Link>
          <Link
            to={`/home/padel`}
            className='italic font-black'
          >
            PÁDEL
          </Link>
        </div>

        <div className='absolute top-0 left-0 w-screen h-screen bg-black/30 -z-10  '></div>
        <img
          src='/assets/images/bg-junio.jpeg'
          alt='background'
          className='absolute opacity-75 top-0 left-0 w-full h-full object-cover object-center -z-20 saturate-80'
        />
      </div>

      <Helmet>
        <title>PrimerGolpe Tenis</title>
      </Helmet>
    </section>
  )
}

export default Welcome
