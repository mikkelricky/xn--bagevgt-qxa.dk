import './convert.scss'

import ReactDOM from 'react-dom'
import React, { useEffect, useState } from 'react'

import Form from 'react-bootstrap/Form'

const App = ({ items = [], selected_item: selectedItemName = null, weight_units: weightUnits = [], volume_units: volumeUnits = [] }) => {
  const selectedItem = (() => {
    if (selectedItemName !== null) {
      const filtered = items.filter(item => item.name === selectedItemName)
      if (filtered.length > 0) {
        return filtered[0]
      }
    }

    return items?.[0] ?? null
  })()

  const [volumeAmount, setVolumeAmount] = useState('1')
  const [volumeUnit, setVolumeUnit] = useState(volumeUnits[0])
  const [item, setItem] = useState(selectedItem)
  const [weightAmount, setWeightAmount] = useState(0)
  const [weightUnit, setWeightUnit] = useState(weightUnits[0])

  useEffect(() => {
    if (volumeAmount && volumeUnit && item && weightUnit) {
      const amount = parseFloat(volumeAmount.replace(/,/, '.'))

      const weightAmount = item.weight * amount * volumeUnit.factor / weightUnit.factor
      setWeightAmount(weightAmount)
    }
  }, [volumeAmount, volumeUnit, item, weightUnit])

  return (
    <div className='convert form-inline' style={{ whiteSpace: 'pre' }}>
      {'The weight of '}
      <Form.Control value={volumeAmount} onChange={(event) => setVolumeAmount(event.target.value)} />
      <Form.Control as='select' onChange={(event) => setVolumeUnit(volumeUnits[event.target.value])}>
        {volumeUnits.map((unit, index) => <option key={index} value={index}>{unit.name}</option>)}
      </Form.Control>
      <Form.Control as='select' className='mx-1' defaultValue={items.indexOf(selectedItem)} onChange={(event) => setItem(items[event.target.value])}>
        {items.map((item, index) => <option key={index} value={index}>{item.name}</option>)}
      </Form.Control>
      {item &&
        <>
          {'is '}
          <strong>{isNaN(weightAmount) ? '–' : weightAmount.toFixed(4)}</strong>
          {' '}
          <Form.Control as='select' className='ml-1' onChange={(event) => setWeightUnit(weightUnits[event.target.value])}>
            {weightUnits.map((unit, index) => <option key={index} value={index}>{unit.name}</option>)}
          </Form.Control>
          .
        </>}
    </div>
  )
}

const el = document.getElementById('app')
const options = JSON.parse(el.dataset.options || '{}')

ReactDOM.render(
  <App {...options} />,
  document.getElementById('app')
)
