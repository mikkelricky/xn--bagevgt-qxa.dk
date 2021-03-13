import Translator from 'bazinga-translator';

const config = require('./translations/config')
for (const [key, value] of Object.entries(config)) {
  Translator[key] = value
}
const da = require('./translations/da.json')
Translator.fromJSON(da)

export default Translator
