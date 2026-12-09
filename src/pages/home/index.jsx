import { Helmet } from 'react-helmet'
import { useParams } from 'react-router-dom'
import { useEffect } from 'react'
import useFetch from '../../hooks/useFetch'
import Loader from '../../components/Loader'
import { Link } from 'react-router-dom'

const Welcome = () => {
  const { data, loading } = useFetch(`/seasons`)
  const { sport } = useParams()
  let sportNumber = 1

  if (sport == 'tenis') sportNumber = 1
  else sportNumber = 2

  useEffect(() => {
    const nav = document.querySelector('.navbar')
    nav.classList.remove('backdrop-blur-md')
    return () => {
      nav.classList.add('backdrop-blur-md')
    }
  }, [])

  if (loading) return <Loader />

  return (
    <section className='fade-in m-auto max-w-lg flex justify-center items-center text-center h-full'>
      <div className='flex flex-col'>
        <div className='text-4xl lg:text-5xl flex flex-col gap-y-4 cursor-pointer transition-colors mx-6 [&>a:last-child]:border-0'>
          {data
            .filter(item => +item.sport === sportNumber)
            .map(item => (
              <Link
                to={`/torneos-temporada/${item.id}`}
                key={item.id}
                className='italic font-black border-b border-white pb-6'
              >
                {item.name}
              </Link>
            ))}
        </div>
        <div className='absolute top-0 left-0 w-screen h-screen bg-black/30 -z-10  '></div>
        <img
          src={sportNumber === 1 ? '/assets/images/tenis.jpg' : '/assets/images/padel.jpg'}
          alt='background'
          className='absolute opacity-60 top-0 left-0 w-full h-full object-cover object-center -z-20'
        />
      </div>

      <Helmet>
        <title>PrimerGolpe Tenis</title>
      </Helmet>
    </section>
  )
}

export default Welcome
