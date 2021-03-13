import './convert.scss'

import ReactDOM from 'react-dom'
import React, { useEffect, useState } from 'react'
import Translator from './translations'

import { Form, Row, Col } from 'react-bootstrap'
import Select from 'react-select'

const App = ({ items = [], selected_item: selectedItemName = null, weight_units: massUnits = [], volume_units: volumeUnits = [] }) => {
  const selectedItem = (() => {
    if (selectedItemName !== null) {
      const filtered = items.filter(item => item.name.toLowerCase() === selectedItemName.toLowerCase())
      if (filtered.length > 0) {
        return filtered[0]
      }
    }

    return null
  })()

  const [volumeAmount, setVolumeAmount] = useState('1')
  const [volumeUnit, setVolumeUnit] = useState(volumeUnits[0])
  const [item, setItem] = useState(selectedItem)
  const [weightAmount, setWeightAmount] = useState(0)
  const [weightUnit, setMassUnit] = useState(massUnits[0])

  useEffect(() => {
    if (volumeAmount && volumeUnit && item && weightUnit) {
      const amount = parseFloat(volumeAmount.replace(/,/, '.'))

      const weightAmount = item.weight * amount * volumeUnit.factor / weightUnit.factor
      setWeightAmount(weightAmount)
    }
  }, [volumeAmount, volumeUnit, item, weightUnit])

  const volumeUnitOptions = volumeUnits.map((item, index) => ({
    value: item,
    label: item.name
  }))

  const massUnitOptions = massUnits.map((item, index) => ({
    value: item,
    label: item.name
  }))

  const itemOptions = items.map((item, index) => ({
    value: item,
    label: item.name
  }))
  const defaultItemOption = itemOptions.filter(option => option.value === selectedItem)[0] ?? null

  return (
    <div className='convert'>
      <Row>
        <Col>
          <Form.Control type='number' value={volumeAmount} onChange={(event) => setVolumeAmount(event.target.value)} />
        </Col>
        <Col>
          <Select options={volumeUnitOptions} defaultValue={volumeUnitOptions[0]} onChange={(option) => setVolumeUnit(option.value)} />
        </Col>
      </Row>
      <Row>
        <Col>
          <Select options={itemOptions} defaultValue={defaultItemOption} placeholder={Translator.trans('Select item …')} onChange={(option) => setItem(option.value)} />
        </Col>
      </Row>
      {volumeAmount && volumeUnit && item &&
        <>
          <Row>
            <Col>
              {Translator.trans('weighs')}
            </Col>
          </Row>
          <Row>
            <Col>
              <span className='form-control'>{isNaN(weightAmount) ? '–' : weightAmount.toFixed(4)}</span>
            </Col>
            <Col>
              <Select options={massUnitOptions} defaultValue={massUnitOptions[0]} onChange={(option) => setMassUnit(option.value)} />
            </Col>
          </Row>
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
