import './convert.scss'

import ReactDOM from 'react-dom'
import React, { useEffect, useState } from 'react'

import Form from 'react-bootstrap/Form'

const volumeUnits = [
  { value: 'mL', label: 'ml', factor: 1 },
  { value: 'tsp', label: 'tbsp', factor: 5 },
  { value: 'tbsp', label: 'tbsp', factor: 15 },
  { value: 'L', label: 'l', factor: 1000 }
]

const weightUnits = [
  { value: 'g', label: 'grams', factor: 1 },
  { value: 'kg', label: 'kilograms', factor: 1000 }
]

const App = ({ items = [] }) => {
  const [volumeAmount, setVolumeAmount] = useState('1')
  const [volumeUnit, setVolumeUnit] = useState(volumeUnits[0])
  const [item, setItem] = useState(items?.[0] ?? null)
  const [weightAmount, setWeightAmount] = useState(0)
  const [weightUnit, setWeightUnit] = useState(weightUnits[0])

  useEffect(() => {
    const amount = parseFloat(volumeAmount.replace(/,/, '.'))

    const weightAmount = item.weightOf1MLInGrams * amount * volumeUnit.factor / weightUnit.factor
    setWeightAmount(weightAmount)
  }, [volumeAmount, volumeUnit, item, weightUnit])

  return (
    <div className='convert form-inline' style={{ whiteSpace: 'pre' }}>
      {'The weight of '}
      <Form.Control value={volumeAmount} onChange={(event) => setVolumeAmount(event.target.value)} />
      <Form.Control as='select' onChange={(event) => setVolumeUnit(volumeUnits[event.target.value])}>
        {volumeUnits.map((unit, index) => <option key={index} value={index}>{unit.label}</option>)}
      </Form.Control>
      <Form.Control as='select' className='mx-1' onChange={(event) => setItem(items[event.target.value])}>
        {items.map((item, index) => <option key={index} value={index}>{item.name}</option>)}
      </Form.Control>
      {'is '}
      <strong>{isNaN(weightAmount) ? '–' : weightAmount.toFixed(4)}</strong>
      {' '}
      <Form.Control as='select' className='ml-1' onChange={(event) => setWeightUnit(weightUnits[event.target.value])}>
        {weightUnits.map((unit, index) => <option key={index} value={index}>{unit.label}</option>)}
      </Form.Control>
      .
    </div>
  )
}

const el = document.getElementById('app')
const options = JSON.parse(el.dataset.options || '{}')

ReactDOM.render(
  <App {...options} />,
  document.getElementById('app')
)
