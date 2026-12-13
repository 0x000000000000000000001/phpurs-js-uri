module Test.Main where

import Prelude

import Data.Maybe (Maybe(..))
import Effect (Effect)
import JSURI (decodeFormURLComponent, decodeURI, decodeURIComponent, encodeFormURLComponent, encodeURI, encodeURIComponent)
import Test.Assert (assertEqual)

main :: Effect Unit
main = do
  assertEqual { actual: encodeURIComponent "\xdc00", expected: Nothing }
  assertEqual { actual: encodeURIComponent "https://purescript.org", expected: Just "https%3A%2F%2Fpurescript.org" }
  assertEqual { actual: encodeURIComponent "abc ABC", expected: Just "abc%20ABC" }
  assertEqual { actual: encodeURIComponent "café 🚀", expected: Just "caf%C3%A9%20%F0%9F%9A%80" }
  assertEqual { actual: encodeFormURLComponent "abc ABC", expected: Just "abc+ABC" }
  assertEqual { actual: encodeFormURLComponent "\xd800", expected: Nothing }

  assertEqual { actual: encodeURI "https://purescript.org/a b?x=1&y=2#z", expected: Just "https://purescript.org/a%20b?x=1&y=2#z" }
  assertEqual { actual: encodeURI "\xdc00", expected: Nothing }

  assertEqual { actual: decodeURIComponent "https%3A%2F%2Fpurescript.org", expected: Just "https://purescript.org" }
  assertEqual { actual: decodeURIComponent "https%3A%2F%2Fpurescript.org?search+query", expected: Just "https://purescript.org?search+query" }
  assertEqual { actual: decodeURIComponent "caf%C3%A9%20%F0%9F%9A%80", expected: Just "café 🚀" }
  assertEqual { actual: decodeURIComponent "%E0%A4%A", expected: Nothing }
  assertEqual { actual: decodeURIComponent "%ZZ", expected: Nothing }

  assertEqual { actual: decodeFormURLComponent "https%3A%2F%2Fpurescript.org?search+query", expected: Just "https://purescript.org?search query" }
  assertEqual { actual: decodeFormURLComponent "%ZZ", expected: Nothing }

  assertEqual { actual: decodeURI "https://purescript.org/a%20b?x=1%2F2", expected: Just "https://purescript.org/a b?x=1%2F2" }
  assertEqual { actual: decodeURI "%ZZ", expected: Nothing }
