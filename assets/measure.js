import './measure.scss'

import $ from 'jquery'
import 'corejs-typeahead'

$(() => {
  // https://typeahead.js.org/examples/
  const substringMatcher = (strs) => {
    return function findMatches (q, cb) {
      // an array that will be populated with substring matches
      const matches = []

      // regex used to determine if a string contains the substring `q`
      const substrRegex = new RegExp(q, 'i')

      // iterate through the pool of strings and for any string that
      // contains the substring `q`, add it to the `matches` array
      $.each(strs, (i, str) => {
        if (substrRegex.test(str)) {
          matches.push(str)
        }
      })

      cb(matches)
    }
  }

  const itemName = $('#measurement_itemName')
  const itemNames = itemName.data('itemNames')
  itemName.typeahead({
    minLength: 1,
    highlight: true
  }, {
    name: 'itemNames',
    source: substringMatcher(itemNames)
  })
})
