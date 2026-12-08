import Groups from './Groups'
import FixtureContainer from './FixtureContainer'

const Tournaments = ({ data }) => {
  return (
    <section>
      {data.type === 1 ? (
        <h2 className='font-bold text-primary text-center text-lg mb-4'>{data.name}</h2>
      ) : (
        <Groups group={data} />
      )}

      <FixtureContainer
        group_id={data.id}
        type={data.type}
      />
    </section>
  )
}

export default Tournaments
