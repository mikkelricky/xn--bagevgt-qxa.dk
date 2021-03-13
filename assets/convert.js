import './convert.scss'

import ReactDOM from 'react-dom'
import React, { useEffect, useState } from 'react'
import Translator from './translations'

import { Form, Row, Col } from 'react-bootstrap'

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
    <div className='convert'>
      <Row>
        <Col>
          <Form.Control value={volumeAmount} onChange={(event) => setVolumeAmount(event.target.value)} />
        </Col>
        <Col>
          <Form.Control as='select' onChange={(event) => setVolumeUnit(volumeUnits[event.target.value])}>
            {volumeUnits.map((unit, index) => <option key={index} value={index}>{unit.name}</option>)}
          </Form.Control>
        </Col>
      </Row>
      <Row>
        <Col>
          <Form.Control as='select' defaultValue={items.indexOf(selectedItem)} onChange={(event) => setItem(items[event.target.value])}>
            {items.map((item, index) => <option key={index} value={index}>{item.name}</option>)}
          </Form.Control>
        </Col>
      </Row>
      <Row>
        <Col>
          {Translator.trans('weighs')}
        </Col>
      </Row>
      {item &&
        <Row>
          <Col>
            <span className='form-control'>{isNaN(weightAmount) ? '–' : weightAmount.toFixed(4)}</span>
          </Col>
          <Col>
            <Form.Control as='select' onChange={(event) => setWeightUnit(weightUnits[event.target.value])}>
              {weightUnits.map((unit, index) => <option key={index} value={index}>{unit.name}</option>)}
            </Form.Control>
          </Col>
        </Row>}
    </div>
  )
}

const el = document.getElementById('app')
const options = JSON.parse(el.dataset.options || '{}')

ReactDOM.render(
  <App {...options} />,
  document.getElementById('app')
)
