<?php
return json_decode(<<<'JSON'
{
  "version": "V96",
  "items": [
    {
      "slug": "doubling-time-calculator",
      "engine": "doubler",
      "title": "Doubling Time Calculator",
      "batch": 90,
      "before": {
        "sections": [
          {
            "heading": "How to use the Doubling Time Calculator",
            "body": "Enter a constant nominal annual growth rate and choose how often growth compounds. The tool estimates the time for one positive starting balance to become twice its original amount, without added contributions or withdrawals. No starting currency amount is needed because the proportional doubling time is the same for every positive starting balance under these assumptions. The default rate is only an editable example, not a current return or an investment recommendation."
          },
          {
            "heading": "Compound-growth formula",
            "body": "If r is the nominal annual percentage rate and m is compounding periods per year, the periodic decimal rate is r/100/m. A balance grows by the factor (1 + r/100/m)^(m × t) over t years in the fractional-period formula. Set that factor equal to two and solve: t = ln(2) / [m × ln(1 + r/100/m)]. This calculator uses log1p internally for small periodic rates. The annual input is nominal: it is divided by the selected frequency, rather than treated as an already effective annual return."
          },
          {
            "heading": "Fractional time versus completed periods",
            "body": "The formula can return part of a compounding period. The result panel separately rounds the required period count up to identify the first completed compounding period at or beyond a doubling. At 100% nominal annual growth compounded annually, a balance doubles after exactly one annual period. At other rates, a fractional-year estimate may fall between crediting dates. The completed-period row makes that distinction explicit. Daily here means exactly 365 equal periods per modeled year; no actual calendar, day-count convention or leap-day crediting is inferred."
          },
          {
            "heading": "Rule of 72 comparison",
            "body": "The Rule of 72 approximates doubling years as 72 divided by an annual percentage rate. It is a shortcut rather than the logarithmic compounding formula. Its accuracy depends on the rate and compounding convention, and it can differ substantially for unusually high or low rates. It is shown as a labeled comparison, not as a guaranteed timetable. At zero growth, the original positive balance does not increase, so no finite doubling time exists and the Rule of 72 is undefined."
          },
          {
            "heading": "Scope and method reference",
            "body": "The model keeps the rate fixed and excludes deposits, withdrawals, fees, taxes and inflation. Variable returns and real-world crediting rules can produce different outcomes. Supported rates are zero or 0.000001–1,000% nominal per year; these are computational inputs, not expected-return claims. Screen values use up to 12 significant digits and CSV retains calculated numbers within JavaScript precision. Period-based constant-rate conventions were checked against Microsoft’s official NPER documentation: https://support.microsoft.com/en-us/excel/functions/nper-function . Checked 10 November 2026. The tool implements the no-payment doubling equation directly."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Do I need to enter a starting balance? No. The model compares a positive starting amount with twice itself.\n\nDoes the main result mean interest is credited fractionally? It is a fractional-period formula estimate; a separate row shows the first completed period.\n\nIs the Rule of 72 exact? No. It is an approximation shown for comparison.\n\nWhat happens at 0%? The balance stays unchanged, so it never doubles under the model.\n\nAre regular deposits included? No. Contributions require a different cash-flow model.\n\nIs this a guaranteed investment return? No. It calculates the constant-rate scenario you enter."
          }
        ],
        "seo_title": "Doubling Time Calculator – Formulas & Examples | RapidCalc",
        "seo_description": "Estimate constant-rate doubling time, completed compounding periods and a labeled Rule of 72 comparison, with steps and CSV.",
        "description": "Estimate constant-rate doubling time, completed compounding periods and a labeled Rule of 72 comparison, with steps and CSV."
      },
      "after": {
        "sections": [
          {
            "heading": "How to estimate a doubling period",
            "body": "Enter a constant nominal annual growth rate and choose how often growth compounds. The tool estimates the time for one positive starting balance to become twice its original amount, without added contributions or withdrawals.\n\nNo starting currency amount is needed because the proportional doubling time is the same for every positive starting balance under these assumptions. The default rate is only an editable example, not a current return or an investment recommendation."
          },
          {
            "heading": "Compound-growth formula",
            "body": "Doubling time = ln(2) / [m × ln(1 + r/m)]. Use r as a decimal annual nominal rate.\n\nIf r is the nominal annual percentage rate and m is compounding periods per year, the periodic decimal rate is r/100/m. A balance grows by the factor (1 + r/100/m)^(m × t) over t years in the fractional-period formula.\n\nSet that factor equal to two and solve: t = ln(2) / [m × ln(1 + r/100/m)]. This calculator uses log1p internally for small periodic rates.\n\nThe annual input is nominal: it is divided by the selected frequency, rather than treated as an already effective annual return."
          },
          {
            "heading": "Fractional time and credited periods",
            "body": "The formula can return part of a compounding period. The result panel separately rounds the required period count up to identify the first completed compounding period at or beyond a doubling.\n\nAt 100% nominal annual growth compounded annually, a balance doubles after exactly one annual period. At other rates, a fractional-year estimate may fall between crediting dates.\n\nThe completed-period row makes that distinction explicit. Daily here means exactly 365 equal periods per modeled year; no actual calendar, day-count convention or leap-day crediting is inferred."
          },
          {
            "heading": "When the Rule of 72 is useful",
            "body": "The Rule of 72 approximates doubling years as 72 divided by an annual percentage rate. It is a shortcut rather than the logarithmic compounding formula.\n\nIts accuracy depends on the rate and compounding convention, and it can differ substantially for unusually high or low rates. It is shown as a labeled comparison, not as a guaranteed timetable.\n\nAt zero growth, the original positive balance does not increase, so no finite doubling time exists and the Rule of 72 is undefined."
          },
          {
            "heading": "Example: formula time versus full periods",
            "body": "At 10% compounded once per year, the formula gives about 7.2725 years. After seven completed annual credits, the growth factor is 1.1^7 = 1.9487171; after eight it is 2.14358881.\n\nThe first completed annual period reaching twice the starting balance is therefore year eight. This distinction matters when interest is credited only at period ends."
          },
          {
            "heading": "Constant-rate assumptions",
            "body": "The model keeps the rate fixed and excludes deposits, withdrawals, fees, taxes and inflation. Variable returns and real-world crediting rules can produce different outcomes.\n\nSupported rates are zero or 0.000001–1,000% nominal per year; these are computational inputs, not expected-return claims. Screen values use up to 12 significant digits and CSV retains calculated numbers within JavaScript precision.\n\nPeriod-based constant-rate conventions were checked against Microsoft’s official NPER documentation: https://support.microsoft.com/en-us/excel/functions/nper-function . Checked 10 November 2026.\n\nThe tool implements the no-payment doubling equation directly."
          },
          {
            "heading": "Nominal rate and compounding frequency",
            "body": "Two balances with the same nominal annual rate can have different doubling times if their crediting frequencies differ. Entering 12% with monthly compounding means 1% per model month, not 12% every month.\n\nThe annual rate field must therefore match the nominal convention used by the model.\n\nThe starting amount does not appear in the answer because it cancels when the target is twice that same amount. A larger starting balance changes the currency gain but does not change the modeled doubling time at an identical constant rate."
          },
          {
            "heading": "Doubling a balance versus reaching a goal",
            "body": "Use this tool for a relative two-times target with no added or withdrawn cash. A savings goal with monthly deposits is a different question: deposits can reach the target earlier without the original balance itself having doubled through growth.\n\nWhen comparing results, keep frequency and rate conventions identical. The Rule of 72 is a quick estimate, while the logarithmic result follows the entered compounding assumption.\n\nNeither number accounts for changing rates or promises that a future balance will follow the model."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Do I need to enter a starting balance?\nNo. The model compares a positive starting amount with twice itself.\n\nDoes the main result mean interest is credited fractionally?\nIt is a fractional-period formula estimate; a separate row shows the first completed period.\n\nIs the Rule of 72 exact?\nNo. It is an approximation shown for comparison.\n\nWhat happens at 0%?\nThe balance stays unchanged, so it never doubles under the model.\n\nAre regular deposits included?\nNo. Contributions require a different cash-flow model.\n\nIs this a guaranteed investment return?\nNo. It calculates the constant-rate scenario you enter.\n\nDoes a larger starting balance double sooner?\nNo. Starting amount cancels for a relative two-times target at the same constant rate.\n\nIs the displayed fractional time always an interest-credit date?\nNo. The completed-period row separately identifies the first full compounding period reaching the target."
          }
        ],
        "seo_title": "Doubling Time Calculator: Compound Growth & Rule of 72 | RapidCalc",
        "seo_description": "Estimate constant-rate doubling time, completed compounding periods and a labeled Rule of 72 comparison, with steps and CSV.",
        "description": "Estimate constant-rate doubling time, completed compounding periods and a labeled Rule of 72 comparison, with steps and CSV."
      }
    },
    {
      "slug": "drywall-calculator",
      "engine": "drywall",
      "title": "Drywall Calculator",
      "batch": 90,
      "before": {
        "sections": [
          {
            "heading": "How to use the Drywall Calculator",
            "body": "Choose rectangular-room dimensions or an already measured gross surface area. For a room, enter length, width and wall height, and select whether to include the flat ceiling. Enter any total area you do not intend to cover, the number of board layers, your extra allowance and the dimensions of one sheet. Sheet units are independent of room units. The main result is a whole-sheet quantity from an area model. Default dimensions and allowance are editable examples, not product or construction recommendations."
          },
          {
            "heading": "Area and sheet formulas",
            "body": "Room wall area = 2 × (length + width) × height. Optional ceiling area = length × width. Net area = gross area − uncovered area. Layer area = net area × number of layers. Required area = layer area × (1 + allowance/100). One-sheet area = sheet length × sheet width after unit conversion. Required sheets = required area / sheet area, rounded up. A 5 m by 4 m room with 2.8 m walls has 50.4 m² of wall area. Deducting 4 m² leaves 46.4 m²; one layer and a 10% example allowance gives 51.04 m²."
          },
          {
            "heading": "Sheets, layers and allowances",
            "body": "The default 8 ft by 4 ft sheet has area 32 ft², or 2.97289728 m². The example 51.04 m² therefore rounds to 18 whole sheets. Enter the actual dimensions of the board you intend to estimate. Layers multiply the area quantity, but the calculator does not determine a suitable number of layers, thickness, fire rating or installation system. Your allowance is an extra area percentage. It does not automatically optimize cuts or certify that a particular layout can be completed with that sheet count."
          },
          {
            "heading": "Room geometry and uncovered areas",
            "body": "Room mode assumes four plain rectangular walls and optionally one flat rectangular ceiling. Irregular outlines, sloping surfaces, columns, recesses and trim require separately measured areas. If your measured area already excludes doors and windows, use a zero uncovered-area deduction. Do not subtract those openings twice. Combine areas using one sheet type before rounding a shared order, rather than rounding each small area independently. A net zero area produces zero sheets. Uncovered area greater than gross area is rejected."
          },
          {
            "heading": "Units, scope and precision",
            "body": "Metres or international feet may be used for room and sheet dimensions. Area and uncovered-area units independently support m² and ft². One foot is exactly 0.3048 m, and one square foot is 0.09290304 m². Sheet counts use a small numerical tolerance near exact whole-number boundaries. The result excludes fasteners, joint compound, tape, labor, price and structural/material requirements. Estimates above one billion sheets are rejected. Screen formatting uses up to 12 significant digits; CSV retains calculated values within JavaScript precision."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Does it include the ceiling? Only when walls plus ceiling is selected.\n\nDoes it plan sheet cuts? No. It divides area by sheet area with your allowance.\n\nAre 4-by-8 sheets required? No. Those are editable defaults; enter your sheet dimensions.\n\nCan I use multiple layers? Yes. Enter a whole-number layer count for the quantity scenario.\n\nDo I subtract openings from an already net area? No. Use zero deduction to avoid subtracting twice.\n\nDoes it specify fire rating or fasteners? No. It estimates board quantity only."
          }
        ],
        "seo_title": "Drywall Calculator – Formulas & Examples | RapidCalc",
        "seo_description": "Estimate whole drywall sheets from room or measured area, uncovered areas, layers, sheet size and your allowance, with steps and CSV.",
        "description": "Estimate whole drywall sheets from room or measured area, uncovered areas, layers, sheet size and your allowance, with steps and CSV."
      },
      "after": {
        "sections": [
          {
            "heading": "Measure a drywall project",
            "body": "Choose rectangular-room dimensions or an already measured gross surface area. For a room, enter length, width and wall height, and select whether to include the flat ceiling.\n\nEnter any total area you do not intend to cover, the number of board layers, your extra allowance and the dimensions of one sheet. Sheet units are independent of room units.\n\nThe main result is a whole-sheet quantity from an area model. Default dimensions and allowance are editable examples, not product or construction recommendations."
          },
          {
            "heading": "Drywall sheet-count formula",
            "body": "Whole sheets = ceiling[net area × layers × (1 + allowance/100) / sheet area].\n\nRoom wall area = 2 × (length + width) × height. Optional ceiling area = length × width.\n\nNet area = gross area − uncovered area. Layer area = net area × number of layers.\n\nRequired area = layer area × (1 + allowance/100). One-sheet area = sheet length × sheet width after unit conversion.\n\nRequired sheets = required area / sheet area, rounded up. A 5 m by 4 m room with 2.8 m walls has 50.4 m² of wall area.\n\nDeducting 4 m² leaves 46.4 m²; one layer and a 10% example allowance gives 51.04 m²."
          },
          {
            "heading": "Layers and extra board allowance",
            "body": "The default 8 ft by 4 ft sheet has area 32 ft², or 2.97289728 m². The example 51.04 m² therefore rounds to 18 whole sheets.\n\nEnter the actual dimensions of the board you intend to estimate. Layers multiply the area quantity, but the calculator does not determine a suitable number of layers, thickness, fire rating or installation system.\n\nYour allowance is an extra area percentage. It does not automatically optimize cuts or certify that a particular layout can be completed with that sheet count."
          },
          {
            "heading": "Wall area and opening deductions",
            "body": "Room mode assumes four plain rectangular walls and optionally one flat rectangular ceiling. Irregular outlines, sloping surfaces, columns, recesses and trim require separately measured areas.\n\nIf your measured area already excludes doors and windows, use a zero uncovered-area deduction. Do not subtract those openings twice.\n\nCombine areas using one sheet type before rounding a shared order, rather than rounding each small area independently. A net zero area produces zero sheets.\n\nUncovered area greater than gross area is rejected."
          },
          {
            "heading": "Example: one layer versus two",
            "body": "For a measured net surface of 48 square feet, one layer and 4 × 8 ft boards, required coverage before allowance is 48/32 = 1.5 sheets. The whole-sheet estimate is two.\n\nTwo layers require 96 square feet, or three sheets before any extra allowance. Rounding each small wall separately can give a different total from rounding one combined area."
          },
          {
            "heading": "Board units and layout limits",
            "body": "Metres or international feet may be used for room and sheet dimensions. Area and uncovered-area units independently support m² and ft².\n\nOne foot is exactly 0.3048 m, and one square foot is 0.09290304 m². Sheet counts use a small numerical tolerance near exact whole-number boundaries.\n\nThe result excludes fasteners, joint compound, tape, labor, price and structural/material requirements. Estimates above one billion sheets are rejected.\n\nScreen formatting uses up to 12 significant digits; CSV retains calculated values within JavaScript precision."
          },
          {
            "heading": "Board coverage and cutting layout",
            "body": "Total area is useful for a first material estimate, but it does not show whether a sheet can bridge a particular wall height or where seams will fall. A narrow offcut may be reusable elsewhere, or it may be unsuitable for the next section.\n\nThe calculator does not make that cutting decision.\n\nFor a whole-room estimate, combine non-overlapping surfaces with the same layer and board assumptions. When some walls need a different board size or number of layers, calculate those groups separately rather than applying one setting to the entire project."
          },
          {
            "heading": "Openings, ceilings and layer counts",
            "body": "Deduct doors and windows only once from the modeled surface. The opening deduction is an area, so a 3 ft by 7 ft door contributes 21 square feet rather than 10 feet.\n\nIf wall and opening units differ, select the appropriate square unit before entering the value.\n\nIncluding a ceiling adds length × width once to room coverage. The layer count then multiplies the remaining total area.\n\nA second layer is a second covering of the same surface; it is not a larger room or an extra ceiling deduction."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Does it include the ceiling?\nOnly when walls plus ceiling is selected.\n\nDoes it plan sheet cuts?\nNo. It divides area by sheet area with your allowance.\n\nAre 4-by-8 sheets required?\nNo. Those are editable defaults; enter your sheet dimensions.\n\nCan I use multiple layers?\nYes. Enter a whole-number layer count for the quantity scenario.\n\nDo I subtract openings from an already net area?\nNo. Use zero deduction to avoid subtracting twice.\n\nDoes it specify fire rating or fasteners?\nNo. It estimates board quantity only.\n\nDoes two layers mean two sheets everywhere?\nIt doubles required coverage before whole-sheet rounding, using the entered sheet size.\n\nDoes the sheet count include screws and joint compound?\nNo. Board area alone does not determine those material quantities."
          }
        ],
        "seo_title": "Drywall Calculator: Sheets, Layers & Room Coverage | RapidCalc",
        "seo_description": "Estimate whole drywall sheets from room or measured area, uncovered areas, layers, sheet size and your allowance, with steps and CSV.",
        "description": "Estimate whole drywall sheets from room or measured area, uncovered areas, layers, sheet size and your allowance, with steps and CSV."
      }
    },
    {
      "slug": "fuel-economy-converter",
      "engine": "fueleconomy",
      "title": "Fuel Economy Converter",
      "batch": 90,
      "before": {
        "sections": [
          {
            "heading": "How to use the Fuel Economy Converter",
            "body": "Enter a positive fuel-economy or fuel-consumption value and select its source unit. Choose the target unit for the same vehicle or scenario. The result shows the selected conversion and common equivalents. Swap units reverses the two selections while retaining your input number. It does not replace the input with the previous result. Use the gallon definition shown on the source specification; US and Imperial MPG are different measures."
          },
          {
            "heading": "Consumption and economy are reciprocal",
            "body": "Litres per 100 kilometres measures fuel used over a distance. Kilometres per litre, miles per litre and MPG measure distance travelled per fuel volume. The relationship between these types is reciprocal rather than a fixed direct multiplier. For example, 8 L/100 km equals 100/8 = 12.5 km/L. If consumption rises from 8 to 10 L/100 km, kilometres per litre falls from 12.5 to 10. The converter does not interpret whether a number is suitable for a particular vehicle."
          },
          {
            "heading": "US and Imperial MPG formulas",
            "body": "One international mile is exactly 1.609344 km. One US liquid gallon is 3.785411784 L, while one Imperial gallon is 4.54609 L. L/100 km = (100 × litres per selected gallon / 1.609344) / MPG. This produces different conversion constants for US and Imperial MPG. At 30 US MPG, consumption is approximately 7.84048611 L/100 km. The equivalent Imperial MPG is a different numeric value because its gallon is larger. Dry gallons are not included."
          },
          {
            "heading": "Other supported units",
            "body": "The converter also supports litres per 100 international miles and international miles per litre. To convert L/100 miles into L/100 km, divide by 1.609344. To convert miles per litre into km/L, multiply by 1.609344, then take the appropriate reciprocal for consumption. All units normalize through L/100 km inside the engine. The same positive source and target unit returns the entered amount, and CSV exports equivalents in all six supported conventions."
          },
          {
            "heading": "Scope, source and precision",
            "body": "This is a unit conversion, not a driving-range, fuel-cost, emissions or vehicle-rating prediction. It does not adjust a laboratory figure for traffic, weather, load, driving style or measurement error. Inputs must be positive, from 10⁻¹² to 10¹²; zero is excluded because distance-per-fuel and fuel-per-distance forms involve reciprocals and could require an infinite result. Gallon factors were checked against NIST unit tables: https://www.nist.gov/pml/special-publication-811/nist-guide-si-appendix-b-conversion-factors/nist-guide-si-appendix-b9 . Screen values show up to 12 significant digits; CSV retains calculated numbers within JavaScript precision."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Is US MPG equal to UK/Imperial MPG? No. The gallon volumes differ.\n\nCan I convert 8 L/100 km to km/L? Yes. It is 12.5 km/L.\n\nWhy does a larger L/100 km number give a smaller km/L value? They measure reciprocal fuel/distance relationships.\n\nCan I enter zero? No. Reciprocal conversions would not produce finite equivalents in all units.\n\nDoes it predict real-world consumption? No. It converts the value you supply.\n\nDoes Swap units convert the existing number? It reverses the selections and keeps the input number."
          }
        ],
        "seo_title": "Fuel Economy Converter – Formulas & Examples | RapidCalc",
        "seo_description": "Convert US/Imperial MPG, L/100 km, km/L and related fuel-economy units with explicit gallon definitions, steps, swap and CSV.",
        "description": "Convert US/Imperial MPG, L/100 km, km/L and related fuel-economy units with explicit gallon definitions, steps, swap and CSV."
      },
      "after": {
        "sections": [
          {
            "heading": "Convert a fuel-economy figure",
            "body": "Enter a positive fuel-economy or fuel-consumption value and select its source unit. Choose the target unit for the same vehicle or scenario.\n\nThe result shows the selected conversion and common equivalents. Swap units reverses the two selections while retaining your input number.\n\nIt does not replace the input with the previous result. Use the gallon definition shown on the source specification; US and Imperial MPG are different measures."
          },
          {
            "heading": "Fuel consumption and economy",
            "body": "L/100 km = 100 / (km/L). US MPG uses 3.785411784 liters per gallon.\n\nLitres per 100 kilometres measures fuel used over a distance. Kilometres per litre, miles per litre and MPG measure distance travelled per fuel volume.\n\nThe relationship between these types is reciprocal rather than a fixed direct multiplier. For example, 8 L/100 km equals 100/8 = 12.5 km/L.\n\nIf consumption rises from 8 to 10 L/100 km, kilometres per litre falls from 12.5 to 10. The converter does not interpret whether a number is suitable for a particular vehicle."
          },
          {
            "heading": "US and Imperial MPG relationship",
            "body": "One international mile is exactly 1.609344 km. One US liquid gallon is 3.785411784 L, while one Imperial gallon is 4.54609 L.\n\nL/100 km = (100 × litres per selected gallon / 1.609344) / MPG. This produces different conversion constants for US and Imperial MPG.\n\nAt 30 US MPG, consumption is approximately 7.84048611 L/100 km. The equivalent Imperial MPG is a different numeric value because its gallon is larger.\n\nDry gallons are not included."
          },
          {
            "heading": "Liters, miles and kilometers",
            "body": "The converter also supports litres per 100 international miles and international miles per litre. To convert L/100 miles into L/100 km, divide by 1.609344.\n\nTo convert miles per litre into km/L, multiply by 1.609344, then take the appropriate reciprocal for consumption. All units normalize through L/100 km inside the engine.\n\nThe same positive source and target unit returns the entered amount, and CSV exports equivalents in all six supported conventions."
          },
          {
            "heading": "Example: reciprocal fuel measures",
            "body": "A vehicle using 5 L/100 km has economy 20 km/L. Another using 10 L/100 km has economy 10 km/L.\n\nDoubling fuel consumption per distance halves distance traveled per liter. The equivalent US MPG figures are about 47.04 and 23.52, respectively.\n\nAlways identify the gallon convention before comparing an MPG figure."
          },
          {
            "heading": "Reading reciprocal results",
            "body": "This is a unit conversion, not a driving-range, fuel-cost, emissions or vehicle-rating prediction. It does not adjust a laboratory figure for traffic, weather, load, driving style or measurement error.\n\nInputs must be positive, from 10⁻¹² to 10¹²; zero is excluded because distance-per-fuel and fuel-per-distance forms involve reciprocals and could require an infinite result. Gallon factors were checked against NIST unit tables: https://www.nist.gov/pml/special-publication-811/nist-guide-si-appendix-b-conversion-factors/nist-guide-si-appendix-b9 .\n\nScreen values show up to 12 significant digits; CSV retains calculated numbers within JavaScript precision."
          },
          {
            "heading": "Which direction means better economy?",
            "body": "In L/100 km or L/100 miles, a smaller number means less fuel for the same distance. In km/L, miles/L or MPG, a larger number means more distance for the same fuel.\n\nThis direction change follows from the reciprocal relationship rather than a difference in vehicle performance.\n\nCompare two vehicles in one common unit before calculating a percentage change. A reduction in liters consumed per distance is not numerically the same percentage as the increase in distance per liter."
          },
          {
            "heading": "Comparing a US and UK specification",
            "body": "A gallon can mean a US liquid gallon or an Imperial gallon. The Imperial gallon is larger, so the numerical Imperial MPG for the same fuel use is higher than US MPG.\n\nA bare MPG label is incomplete for conversion purposes.\n\nUse the manufacturer or test report to establish the original convention. Converting the units does not harmonize different test cycles, driving speeds, temperatures or road conditions.\n\nThe resulting numbers describe equivalent unit expressions of the input, not a prediction of your next trip."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Is US MPG equal to UK/Imperial MPG?\nNo. The gallon volumes differ.\n\nCan I convert 8 L/100 km to km/L?\nYes. It is 12.5 km/L.\n\nWhy does a larger L/100 km number give a smaller km/L value?\nThey measure reciprocal fuel/distance relationships.\n\nCan I enter zero?\nNo. Reciprocal conversions would not produce finite equivalents in all units.\n\nDoes it predict real-world consumption?\nNo. It converts the value you supply.\n\nDoes Swap units convert the existing number?\nIt reverses the selections and keeps the input number.\n\nIs lower always better?\nLower consumption units are better for fuel use; economy units such as km/L increase as fuel economy improves.\n\nCan I average two MPG numbers directly?\nA trip average should be based on total distance and total fuel; a simple mean may misrepresent unequal trips."
          }
        ],
        "seo_title": "Fuel Economy Converter: US MPG, UK MPG & L/100 km | RapidCalc",
        "seo_description": "Convert US/Imperial MPG, L/100 km, km/L and related fuel-economy units with explicit gallon definitions, steps, swap and CSV.",
        "description": "Convert US/Imperial MPG, L/100 km, km/L and related fuel-economy units with explicit gallon definitions, steps, swap and CSV."
      }
    },
    {
      "slug": "power-calculator",
      "engine": "power",
      "title": "Power Calculator",
      "batch": 90,
      "before": {
        "sections": [
          {
            "heading": "How to use the Power Calculator",
            "body": "Choose whether to find average power, energy or elapsed time. Enter the other two quantities and select a unit for each. Only fields needed by that mode are active. The engine converts to joules, seconds and watts before solving. The main result follows the selected mode, and additional rows show the full set of quantities with common energy and power equivalents. This calculator describes an energy transfer over an interval, rather than estimating an instantaneous peak."
          },
          {
            "heading": "Power, energy and time formulas",
            "body": "Average power P = energy E / elapsed time t. Rearranging gives energy E = P × t and time t = E/P. One watt is one joule per second. If one kilowatt-hour of energy transfers over one hour, normalized energy is 3,600,000 J and time is 3,600 s, giving average power 1,000 W. If the same energy transfers over two hours, the average power is 500 W. These are mathematical relationships; they do not select a suitable device or operating schedule."
          },
          {
            "heading": "Energy units versus power units",
            "body": "J, kJ, MJ, Wh and kWh measure energy. mW, W, kW and MW measure power. A kilowatt-hour is 3,600,000 joules, not a power level by itself. A watt-hour is 3,600 joules. A milliwatt is 0.001 W, a kilowatt is 1,000 W and a megawatt is 1,000,000 W. Time units are seconds, minutes, hours and 24-hour days. All unit selections are explicit and independent, so energy in kWh can be paired with elapsed time in minutes."
          },
          {
            "heading": "Average versus constant power",
            "body": "Power computed from total energy and time is an interval average. A changing power draw can have peaks above or below that average. In energy mode, the entered power is treated as the average across the entire entered time. The tool does not infer startup surges, duty cycles, losses, efficiency or input/output boundaries. Make sure the energy and power refer to the same boundary: for example, do not compare input electrical energy with useful output power without accounting separately for conversion losses."
          },
          {
            "heading": "Zero cases and scope",
            "body": "Zero energy with positive time gives zero average power. Energy mode permits zero power or zero time, giving zero energy under the stated formula. Time mode requires positive power and permits zero energy, giving zero time. Power cannot be determined by E/t when time is zero, and time cannot be determined by E/P when power is zero. Negative values are excluded. The normalized limits are 10²⁴ J, 10¹² seconds and 10¹⁸ W. These are computational boundaries, not safe operating or physical-performance claims. No voltage/current model, electrical installation, equipment rating or price is calculated."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Is kWh the same as kW? No. kWh measures energy; kW measures power.\n\nCan I solve for time? Yes, with energy and positive power.\n\nDoes the result show peak power? No. Energy divided by elapsed time gives average power.\n\nDoes it include efficiency losses? No. Use quantities referring to the same input/output boundary.\n\nCan I enter zero? Some modes support it; time or power used as a divisor must be positive.\n\nWhat is a day in this calculator? Exactly 24 hours, without calendar or daylight-saving adjustments."
          }
        ],
        "seo_title": "Power Calculator – Formulas & Examples | RapidCalc",
        "seo_description": "Calculate average power, energy or elapsed time with explicit SI and Wh/kWh units, clear formulas, zero-case handling and CSV.",
        "description": "Calculate average power, energy or elapsed time with explicit SI and Wh/kWh units, clear formulas, zero-case handling and CSV."
      },
      "after": {
        "sections": [
          {
            "heading": "Choose power, energy or time",
            "body": "Choose whether to find average power, energy or elapsed time. Enter the other two quantities and select a unit for each.\n\nOnly fields needed by that mode are active. The engine converts to joules, seconds and watts before solving.\n\nThe main result follows the selected mode, and additional rows show the full set of quantities with common energy and power equivalents. This calculator describes an energy transfer over an interval, rather than estimating an instantaneous peak."
          },
          {
            "heading": "Power and energy formulas",
            "body": "Average power P = E/t; energy E = Pt; elapsed time t = E/P.\n\nAverage power P = energy E / elapsed time t. Rearranging gives energy E = P × t and time t = E/P.\n\nOne watt is one joule per second. If one kilowatt-hour of energy transfers over one hour, normalized energy is 3,600,000 J and time is 3,600 s, giving average power 1,000 W.\n\nIf the same energy transfers over two hours, the average power is 500 W. These are mathematical relationships; they do not select a suitable device or operating schedule."
          },
          {
            "heading": "Joules, Wh and kWh explained",
            "body": "J, kJ, MJ, Wh and kWh measure energy. mW, W, kW and MW measure power. A kilowatt-hour is 3,600,000 joules, not a power level by itself.\n\nA watt-hour is 3,600 joules. A milliwatt is 0.001 W, a kilowatt is 1,000 W and a megawatt is 1,000,000 W.\n\nTime units are seconds, minutes, hours and 24-hour days. All unit selections are explicit and independent, so energy in kWh can be paired with elapsed time in minutes."
          },
          {
            "heading": "Average power over an interval",
            "body": "Power computed from total energy and time is an interval average. A changing power draw can have peaks above or below that average.\n\nIn energy mode, the entered power is treated as the average across the entire entered time. The tool does not infer startup surges, duty cycles, losses, efficiency or input/output boundaries.\n\nMake sure the energy and power refer to the same boundary: for example, do not compare input electrical energy with useful output power without accounting separately for conversion losses."
          },
          {
            "heading": "Example: equal energy at different power",
            "body": "A device averaging 200 W for three hours transfers 200 × 3 = 600 Wh, or 0.6 kWh. In joules that is 2,160,000 J.\n\nIf the same energy transfers over six hours, average power is 100 W. The energy total is unchanged even though the rate of transfer differs."
          },
          {
            "heading": "Supported zero cases",
            "body": "Zero energy with positive time gives zero average power. Energy mode permits zero power or zero time, giving zero energy under the stated formula.\n\nTime mode requires positive power and permits zero energy, giving zero time. Power cannot be determined by E/t when time is zero, and time cannot be determined by E/P when power is zero.\n\nNegative values are excluded. The normalized limits are 10²⁴ J, 10¹² seconds and 10¹⁸ W.\n\nThese are computational boundaries, not safe operating or physical-performance claims. No voltage/current model, electrical installation, equipment rating or price is calculated."
          },
          {
            "heading": "Why kW and kWh answer different questions",
            "body": "A power value states a rate of energy transfer. An energy value states the accumulated amount over an interval.\n\nA 2 kW rating does not by itself establish a daily energy total; duration and actual average operation must also be known.\n\nIn energy mode, use average power over the entered duration. A device switching between levels can have a lower average than its highest setting.\n\nThis calculation does not determine that average from a duty cycle, but it can use an average you have measured or computed separately."
          },
          {
            "heading": "Keep the energy boundary consistent",
            "body": "Energy supplied to a system and useful energy delivered by it may differ. Pairing input energy with output power would mix boundaries and make the computed time misleading unless losses are accounted for separately.\n\nChoose quantities describing the same transfer.\n\nFor a measured energy total, dividing by the corresponding elapsed interval yields average power. Short peaks may be much higher.\n\nUse that average for an interval comparison, while keeping equipment ratings and peak requirements as separate information."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Is kWh the same as kW?\nNo. kWh measures energy; kW measures power.\n\nCan I solve for time?\nYes, with energy and positive power.\n\nDoes the result show peak power?\nNo. Energy divided by elapsed time gives average power.\n\nDoes it include efficiency losses?\nNo. Use quantities referring to the same input/output boundary.\n\nCan I enter zero?\nSome modes support it; time or power used as a divisor must be positive.\n\nWhat is a day in this calculator?\nExactly 24 hours, without calendar or daylight-saving adjustments.\n\nCan two devices use equal energy at different power levels?\nYes. The lower-power transfer can take longer.\n\nCan I derive daily energy from a power rating alone?\nNo. You also need an appropriate operating duration and average-power assumption."
          }
        ],
        "seo_title": "Power Calculator: Energy, Watts & Elapsed Time | RapidCalc",
        "seo_description": "Calculate average power, energy or elapsed time with explicit SI and Wh/kWh units, clear formulas, zero-case handling and CSV.",
        "description": "Calculate average power, energy or elapsed time with explicit SI and Wh/kWh units, clear formulas, zero-case handling and CSV."
      }
    },
    {
      "slug": "running-cadence-calculator",
      "engine": "cadence",
      "title": "Running Cadence Calculator",
      "batch": 90,
      "before": {
        "sections": [
          {
            "heading": "How to use the Running Cadence Calculator",
            "body": "Choose cadence, modeled step count or elapsed time as the quantity to find. To calculate cadence, enter an observed contact count and the elapsed time. To estimate steps, enter a cadence and duration. To calculate time, enter a contact count and a positive cadence. The reported cadence always counts both feet in steps per minute. Default values are arithmetic examples, not training targets. This tool does not estimate running speed, fitness or a recommended cadence for an individual."
          },
          {
            "heading": "Cadence, count and time formulas",
            "body": "Cadence in steps per minute = all-foot steps × 60 / elapsed seconds. Modeled steps = cadence × elapsed seconds / 60. Elapsed seconds = steps × 60 / cadence. For 600 contacts from both feet over four minutes, cadence is 600/4 = 150 steps/min. At that constant cadence, two minutes corresponds to 300 modeled steps. A computed step count may be fractional because the tool calculates a rate-based scenario rather than rounding it into an observed contact count."
          },
          {
            "heading": "Steps versus two-step cycles",
            "body": "One step in this tool is one foot contact. A full left-plus-right pair contains two steps under an alternating-step assumption. The additional two-step-cycle row is therefore cadence divided by two; it is not another all-foot cadence measurement. If you counted contacts from only one foot, choose the one-foot option to double that count before calculating. This doubling is an explicit counting assumption, not automatic detection of gait. If your original count already includes both feet, choose both feet and do not double it again."
          },
          {
            "heading": "Elapsed time and rest periods",
            "body": "Enter whole hours and whole minutes, with optional fractional seconds below 60. The calculator cannot detect whether the entered duration includes pauses. A duration including rests produces an overall cadence across that full interval; a moving-only measurement requires you to supply a matching moving-only count and duration. Modeled steps and time assume the stated cadence remains constant. The clock display rounds to whole seconds, while positive sub-second results are labeled below one second and the numeric-seconds row and CSV retain the computed value."
          },
          {
            "heading": "Zero cases, limits and scope",
            "body": "Cadence calculation requires positive elapsed time and permits a zero observed count. Step-estimate mode allows zero cadence or zero time, giving zero modeled steps. Time calculation requires positive cadence and permits a zero count, giving zero time. Known counts must be nonnegative whole numbers up to one billion; computed counts may be fractional. Numerical output limits are 10¹² steps, 10¹² seconds and 10⁹ steps/min. These are computational limits, not plausible or recommended human-performance ranges. No stride-length, injury-risk, target cadence, heart-rate or training assessment is produced. Screen formatting uses up to 12 significant digits and CSV retains JavaScript numerical precision."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Does cadence count both feet? Yes. All-foot steps per minute is the main measure.\n\nWhat if I counted only one foot? Select that counting basis; the tool doubles the count under an alternating-step assumption.\n\nIs 150 steps/min a recommended target? No. It is only an editable example.\n\nWhy is the modeled count fractional? It is rate multiplied by time, not a recorded integer count.\n\nDoes it remove rest time? No. Enter a count and time measured over the same intended interval.\n\nCan it calculate running speed? No. Speed would also require distance or a defined step-length model."
          }
        ],
        "seo_title": "Running Cadence Calculator – Formulas & Examples | RapidCalc",
        "seo_description": "Calculate all-foot running cadence, modeled step count or elapsed time with explicit counting basis, formula steps and CSV.",
        "description": "Calculate all-foot running cadence, modeled step count or elapsed time with explicit counting basis, formula steps and CSV."
      },
      "after": {
        "sections": [
          {
            "heading": "Measure an all-foot running cadence",
            "body": "Choose cadence, modeled step count or elapsed time as the quantity to find. To calculate cadence, enter an observed contact count and the elapsed time.\n\nTo estimate steps, enter a cadence and duration. To calculate time, enter a contact count and a positive cadence.\n\nThe reported cadence always counts both feet in steps per minute. Default values are arithmetic examples, not training targets.\n\nThis tool does not estimate running speed, fitness or a recommended cadence for an individual."
          },
          {
            "heading": "Cadence and duration formulas",
            "body": "All-foot cadence = step contacts × 60 / elapsed seconds.\n\nCadence in steps per minute = all-foot steps × 60 / elapsed seconds. Modeled steps = cadence × elapsed seconds / 60.\n\nElapsed seconds = steps × 60 / cadence. For 600 contacts from both feet over four minutes, cadence is 600/4 = 150 steps/min.\n\nAt that constant cadence, two minutes corresponds to 300 modeled steps. A computed step count may be fractional because the tool calculates a rate-based scenario rather than rounding it into an observed contact count."
          },
          {
            "heading": "One-foot counts and two-step cycles",
            "body": "One step in this tool is one foot contact. A full left-plus-right pair contains two steps under an alternating-step assumption.\n\nThe additional two-step-cycle row is therefore cadence divided by two; it is not another all-foot cadence measurement. If you counted contacts from only one foot, choose the one-foot option to double that count before calculating.\n\nThis doubling is an explicit counting assumption, not automatic detection of gait. If your original count already includes both feet, choose both feet and do not double it again."
          },
          {
            "heading": "Choosing the measured interval",
            "body": "Enter whole hours and whole minutes, with optional fractional seconds below 60. The calculator cannot detect whether the entered duration includes pauses.\n\nA duration including rests produces an overall cadence across that full interval; a moving-only measurement requires you to supply a matching moving-only count and duration. Modeled steps and time assume the stated cadence remains constant.\n\nThe clock display rounds to whole seconds, while positive sub-second results are labeled below one second and the numeric-seconds row and CSV retain the computed value."
          },
          {
            "heading": "Example: converting a one-foot count",
            "body": "Counting 45 contacts of one foot in 30 seconds gives an alternating all-foot estimate of 90 contacts in that interval. Cadence is 90 × 60/30 = 180 steps per minute.\n\nCounting both feet over that same interval should therefore use 90 as the step count rather than doubling it again."
          },
          {
            "heading": "Zero inputs and result precision",
            "body": "Cadence calculation requires positive elapsed time and permits a zero observed count. Step-estimate mode allows zero cadence or zero time, giving zero modeled steps.\n\nTime calculation requires positive cadence and permits a zero count, giving zero time. Known counts must be nonnegative whole numbers up to one billion; computed counts may be fractional.\n\nNumerical output limits are 10¹² steps, 10¹² seconds and 10⁹ steps/min. These are computational limits, not plausible or recommended human-performance ranges.\n\nNo stride-length, injury-risk, target cadence, heart-rate or training assessment is produced. Screen formatting uses up to 12 significant digits and CSV retains JavaScript numerical precision."
          },
          {
            "heading": "Choose a counting method before entering data",
            "body": "If your observed count already includes both feet, select the all-foot basis. Selecting the one-foot option would double an already complete count.\n\nIf you count just one foot, the tool doubles it under an alternating-step assumption.\n\nA two-step cycle is different from one contact. Reporting 90 cycles per minute and 180 all-foot steps per minute can describe the same alternating sequence.\n\nState the convention when sharing a result so that a factor-of-two difference is not mistaken for a performance change."
          },
          {
            "heading": "Interval averages and rest time",
            "body": "Count and duration must cover the same interval. Including a pause in duration while counting only moving contacts lowers the overall average, which is appropriate if you want contacts per minute across the entire elapsed session.\n\nFor a moving-interval measurement, use the time and contacts from that moving interval consistently. Do not remove time from one input but leave its contacts in the other.\n\nShort counting windows can magnify counting error when scaled to one minute; the result is arithmetic based on your observation, not a recommended cadence."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Does cadence count both feet?\nYes. All-foot steps per minute is the main measure.\n\nWhat if I counted only one foot?\nSelect that counting basis; the tool doubles the count under an alternating-step assumption.\n\nIs 150 steps/min a recommended target?\nNo. It is only an editable example.\n\nWhy is the modeled count fractional?\nIt is rate multiplied by time, not a recorded integer count.\n\nDoes it remove rest time?\nNo. Enter a count and time measured over the same intended interval.\n\nCan it calculate running speed?\nNo. Speed would also require distance or a defined step-length model.\n\nWhat happens if I count both feet and choose one-foot basis?\nThe result will be doubled incorrectly.\n\nDoes a higher cadence establish better running form?\nNo. This calculator does not evaluate technique or recommend a target."
          }
        ],
        "seo_title": "Running Cadence Calculator: Steps per Minute & Time | RapidCalc",
        "seo_description": "Calculate all-foot running cadence, modeled step count or elapsed time with explicit counting basis, formula steps and CSV.",
        "description": "Calculate all-foot running cadence, modeled step count or elapsed time with explicit counting basis, formula steps and CSV."
      }
    },
    {
      "slug": "scientific-notation-calculator",
      "engine": "scientificnotation",
      "title": "Scientific Notation Calculator",
      "batch": 91,
      "before": {
        "sections": [
          {
            "heading": "How to use this calculator",
            "body": "Enter a signed decimal number or E notation, such as 0.00042 or 4.2e-4. Choose the number of significant digits from 1 to 15. The result shows a normalized coefficient and a base-ten exponent. Additional rows show the equivalent E notation and rounded decimal. Enter the number without currency symbols or thousands separators. E notation is an input format, not a separate unit. Changing significant digits changes the displayed rounding, rather than changing the original input."
          },
          {
            "heading": "Formula and method",
            "body": "A nonzero number x is written as c × 10^n, where n is an integer and 1 ≤ |c| < 10. Moving the decimal point left creates a positive exponent; moving it right creates a negative exponent. The coefficient is rounded to the requested significant digits. Rounding can carry into the next power of ten: 999.9 rounded to three significant digits becomes 1.00 × 10^3. Zero is displayed with exponent zero because its normalized exponent is not unique."
          },
          {
            "heading": "Worked example",
            "body": "For 123456 with six significant digits, the result is 1.23456 × 10^5. For 0.00042 with two significant digits, it is 4.2 × 10^-4. A negative sign stays with the coefficient, so -4200 at three significant digits becomes -4.20 × 10^3. Trailing zeros in the coefficient record the requested display precision; they do not establish the precision of a physical measurement."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "The supported nonzero input magnitude is 1e-100 through 1e100. JavaScript numbers use binary floating-point arithmetic, and input decimals may not be represented exactly. Up to 15 significant digits can be requested. This tool formats numeric values rather than performing arbitrary-precision decimal rounding or uncertainty analysis. The rounded decimal row may omit insignificant trailing zeros; the coefficient retains them. CSV includes both the entered numeric value and the rounded representation."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Can I enter a negative number? Yes. Its sign is retained in the coefficient.\n\nDoes a negative exponent mean a negative number? No. It means a fractional power of ten.\n\nCan I type E notation? Yes, for example 1.25e6.\n\nWhy did the exponent increase after rounding? Rounding a coefficient to 10 normalizes it to 1 with an exponent one larger.\n\nDoes this determine measurement precision? No. You choose the significant digits."
          }
        ],
        "seo_title": "Scientific Notation Calculator – Formulas & Examples | RapidCalc",
        "seo_description": "Convert a number to scientific and E notation with selectable significant digits, a normalized coefficient, examples and CSV.",
        "description": "Convert a number to scientific and E notation with selectable significant digits, a normalized coefficient, examples and CSV."
      },
      "after": {
        "sections": [
          {
            "heading": "Write a number in scientific notation",
            "body": "Enter a signed decimal number or E notation, such as 0.00042 or 4.2e-4. Choose the number of significant digits from 1 to 15.\n\nThe result shows a normalized coefficient and a base-ten exponent. Additional rows show the equivalent E notation and rounded decimal.\n\nEnter the number without currency symbols or thousands separators. E notation is an input format, not a separate unit.\n\nChanging significant digits changes the displayed rounding, rather than changing the original input."
          },
          {
            "heading": "Normalized coefficient and exponent",
            "body": "x = c × 10ⁿ, with 1 ≤ |c| < 10 for a nonzero value.\n\nA nonzero number x is written as c × 10^n, where n is an integer and 1 ≤ |c| < 10. Moving the decimal point left creates a positive exponent; moving it right creates a negative exponent.\n\nThe coefficient is rounded to the requested significant digits. Rounding can carry into the next power of ten: 999.9 rounded to three significant digits becomes 1.00 × 10^3.\n\nZero is displayed with exponent zero because its normalized exponent is not unique."
          },
          {
            "heading": "Example: small numbers and rounding carries",
            "body": "For 123456 with six significant digits, the result is 1.23456 × 10^5. For 0.00042 with two significant digits, it is 4.2 × 10^-4.\n\nA negative sign stays with the coefficient, so -4200 at three significant digits becomes -4.20 × 10^3. Trailing zeros in the coefficient record the requested display precision; they do not establish the precision of a physical measurement."
          },
          {
            "heading": "Significant digits and numeric limits",
            "body": "The supported nonzero input magnitude is 1e-100 through 1e100. JavaScript numbers use binary floating-point arithmetic, and input decimals may not be represented exactly.\n\nUp to 15 significant digits can be requested. This tool formats numeric values rather than performing arbitrary-precision decimal rounding or uncertainty analysis.\n\nThe rounded decimal row may omit insignificant trailing zeros; the coefficient retains them. CSV includes both the entered numeric value and the rounded representation."
          },
          {
            "heading": "Example: another rounding case",
            "body": "For 0.006789 with three significant digits, move the decimal three places right to obtain 6.789 × 10^-3, then round the coefficient to 6.79. For 9,999 with three significant digits, rounding carries into the next exponent: 1.00 × 10^4.\n\nKeep the requested trailing zeros in the coefficient when communicating the chosen precision."
          },
          {
            "heading": "Scientific notation versus E notation",
            "body": "The expressions 6.79 × 10^-3 and 6.79e-3 represent the same number. E notation is convenient in calculator input fields because the exponent can be typed on one line.\n\nThe letter e in this format is an exponent marker, not Euler’s number.\n\nUse the exponent sign carefully. A positive exponent shifts a decimal toward a larger magnitude, while a negative exponent scales it downward.\n\nThe sign in front of the coefficient independently determines whether the value itself is positive or negative."
          },
          {
            "heading": "Significant digits are different from decimal places",
            "body": "Three significant digits do not always mean three digits after the decimal point. The value 12,300 written as 1.23 × 10^4 uses three significant digits, while 0.00123 uses three significant digits despite several leading zeros.\n\nChoose the precision needed for your communication, then compare the rounded representation with the original value. This formatting choice cannot recover digits that were absent from a measurement or lost when the original input was rounded."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Can I enter a negative number?\nYes. Its sign is retained in the coefficient.\n\nDoes a negative exponent mean a negative number?\nNo. It means a fractional power of ten.\n\nCan I type E notation?\nYes, for example 1.25e6.\n\nWhy did the exponent increase after rounding?\nRounding a coefficient to 10 normalizes it to 1 with an exponent one larger.\n\nDoes this determine measurement precision?\nNo. You choose the significant digits.\n\nIs the e in 2e5 Euler’s number?\nNo. It marks a base-ten exponent in numeric input.\n\nDoes three significant digits always mean three decimal places?\nNo. Significant digits count meaningful digits from the first nonzero digit."
          }
        ],
        "seo_title": "Scientific Notation Calculator: E Notation & Significant Digits | RapidCalc",
        "seo_description": "Convert a number to scientific and E notation with selectable significant digits, a normalized coefficient, examples and CSV.",
        "description": "Convert a number to scientific and E notation with selectable significant digits, a normalized coefficient, examples and CSV."
      }
    },
    {
      "slug": "work-hours-calculator",
      "engine": "workhours",
      "title": "Work Hours Calculator",
      "batch": 91,
      "before": {
        "sections": [
          {
            "heading": "How to use this calculator",
            "body": "Enter the start and end using separate 24-hour hour and minute fields. Choose Same day or Next day explicitly. Enter the total unpaid break in whole minutes and the number of identical shifts to repeat. The main result is net hours and minutes for one shift. Additional rows show decimal hours and the total for the repeated shifts. Only subtract breaks that you intend to exclude from the total. This is a duration calculator and does not determine which breaks should legally be paid."
          },
          {
            "heading": "Formula and method",
            "body": "Convert each time to minutes after midnight: minutes = 60 × hour + minute. Elapsed minutes = end − start, adding 1,440 minutes when Next day is selected. Net minutes = elapsed minutes − unpaid break minutes. Decimal hours = net minutes / 60. The repeated total is net minutes multiplied by the number of identical shifts. Negative elapsed time and breaks larger than the shift are rejected. The model supports shifts up to 24 hours."
          },
          {
            "heading": "Worked example",
            "body": "09:00 to 17:30 on the same day is 510 elapsed minutes. Subtracting a 30-minute unpaid break gives 480 net minutes, or 8 hours. Five identical shifts give 40 hours. For an overnight example, 22:00 to 06:00 with Next day selected is 480 elapsed minutes. Subtract a 30-minute break for 450 net minutes, which is 7 hours 30 minutes or 7.5 decimal hours."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "This model uses a fixed 24-hour clock without dates or time zones. It does not adjust for daylight-saving transitions, clock changes or travel. Seconds are not accepted. Identical start and end times mean zero hours on the same day and 24 hours on the next day. Up to 366 identical shifts can be repeated; the tool does not construct a weekly timesheet with different shifts. It does not calculate pay, taxes, overtime, payroll rounding or statutory entitlements."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Can I calculate an overnight shift? Yes. Select Next day.\n\nIs 7 hours 30 minutes equal to 7.30 hours? No. It equals 7.5 decimal hours.\n\nWhat if the times are identical? Same day gives zero hours; Next day gives 24 hours.\n\nDoes it apply overtime rules? No. It reports elapsed and net durations only.\n\nCan shifts have different times? This model repeats one identical shift; calculate different shifts separately."
          }
        ],
        "seo_title": "Work Hours Calculator – Formulas & Examples | RapidCalc",
        "seo_description": "Calculate net work hours from start and end times, unpaid breaks and overnight shifts, with decimal hours and CSV.",
        "description": "Calculate net work hours from start and end times, unpaid breaks and overnight shifts, with decimal hours and CSV."
      },
      "after": {
        "sections": [
          {
            "heading": "Enter a shift and unpaid breaks",
            "body": "Enter the start and end using separate 24-hour hour and minute fields. Choose Same day or Next day explicitly.\n\nEnter the total unpaid break in whole minutes and the number of identical shifts to repeat. The main result is net hours and minutes for one shift.\n\nAdditional rows show decimal hours and the total for the repeated shifts. Only subtract breaks that you intend to exclude from the total.\n\nThis is a duration calculator and does not determine which breaks should legally be paid."
          },
          {
            "heading": "Clock-time and net-hours formulas",
            "body": "Net minutes = elapsed shift minutes − unpaid break minutes. Decimal hours = net minutes / 60.\n\nConvert each time to minutes after midnight: minutes = 60 × hour + minute. Elapsed minutes = end − start, adding 1,440 minutes when Next day is selected.\n\nNet minutes = elapsed minutes − unpaid break minutes. Decimal hours = net minutes / 60.\n\nThe repeated total is net minutes multiplied by the number of identical shifts. Negative elapsed time and breaks larger than the shift are rejected.\n\nThe model supports shifts up to 24 hours."
          },
          {
            "heading": "Example: daytime and overnight shifts",
            "body": "09:00 to 17:30 on the same day is 510 elapsed minutes. Subtracting a 30-minute unpaid break gives 480 net minutes, or 8 hours.\n\nFive identical shifts give 40 hours. For an overnight example, 22:00 to 06:00 with Next day selected is 480 elapsed minutes.\n\nSubtract a 30-minute break for 450 net minutes, which is 7 hours 30 minutes or 7.5 decimal hours."
          },
          {
            "heading": "Shift boundaries and payroll scope",
            "body": "This model uses a fixed 24-hour clock without dates or time zones. It does not adjust for daylight-saving transitions, clock changes or travel.\n\nSeconds are not accepted. Identical start and end times mean zero hours on the same day and 24 hours on the next day.\n\nUp to 366 identical shifts can be repeated; the tool does not construct a weekly timesheet with different shifts. It does not calculate pay, taxes, overtime, payroll rounding or statutory entitlements."
          },
          {
            "heading": "Example: another shift calculation",
            "body": "A shift from 08:15 to 16:45 lasts 8 hours 30 minutes. Removing a 45-minute unpaid break leaves 7 hours 45 minutes, or 7.75 decimal hours.\n\nFour identical shifts give 31 hours. Entering 7.45 as a decimal number would describe a different duration, because the minutes part must be divided by 60."
          },
          {
            "heading": "Hours and minutes versus decimal hours",
            "body": "The clock display and decimal display express one duration in different ways. Fifteen minutes is 0.25 hours, thirty minutes is 0.5 hours and forty-five minutes is 0.75 hours.\n\nA payroll or spreadsheet field may expect either convention.\n\nCheck the destination format before copying a result. Keep the net-minute total when combining shifts, then convert the total to hours.\n\nRounding every small duration first can create an avoidable difference in a repeated total."
          },
          {
            "heading": "When to choose the next day",
            "body": "For a shift beginning late at night and ending the following morning, select Next day explicitly. A 21:30 to 05:15 shift then has 7 hours 45 minutes of elapsed time before break deductions.\n\nThe selector distinguishes the date relationship; it is not an automatic correction for an end time earlier on the clock. The model still limits a shift to 24 hours.\n\nRepeated shifts use the same entered duration, so calculate separate schedules independently when their start times or breaks differ."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Can I calculate an overnight shift?\nYes. Select Next day.\n\nIs 7 hours 30 minutes equal to 7.30 hours?\nNo. It equals 7.5 decimal hours.\n\nWhat if the times are identical?\nSame day gives zero hours; Next day gives 24 hours.\n\nDoes it apply overtime rules?\nNo. It reports elapsed and net durations only.\n\nCan shifts have different times?\nThis model repeats one identical shift; calculate different shifts separately.\n\nHow many decimal hours is 45 minutes?\n0.75 hours.\n\nDoes repeating a shift construct a calendar schedule?\nNo. It multiplies the same net duration by the entered shift count."
          }
        ],
        "seo_title": "Work Hours Calculator: Breaks, Overnight & Decimal Hours | RapidCalc",
        "seo_description": "Calculate net work hours from start and end times, unpaid breaks and overnight shifts, with decimal hours and CSV.",
        "description": "Calculate net work hours from start and end times, unpaid breaks and overnight shifts, with decimal hours and CSV."
      }
    },
    {
      "slug": "data-storage-converter",
      "engine": "datastorage",
      "title": "Data Storage Converter",
      "batch": 91,
      "before": {
        "sections": [
          {
            "heading": "How to use this calculator",
            "body": "Enter a nonnegative data amount, choose its unit and choose the destination unit. The main result follows the selected destination, while the table shows all ten supported units. Swap exchanges the unit selections and keeps the entered number. Decimal units and binary units are deliberately labeled separately. Use GB when the value means one billion bytes, and GiB when it means 1,073,741,824 bytes. This converter handles storage amounts rather than network rates."
          },
          {
            "heading": "Formula and method",
            "body": "First convert the input to bytes by multiplying it by the source-unit factor. Divide that byte total by the destination-unit factor. One byte is eight bits. Decimal kB, MB, GB and TB use powers of 1,000. Binary KiB, MiB, GiB and TiB use powers of 1,024. These definitions make the conversion explicit without assuming that a product label using GB actually intended a binary unit."
          },
          {
            "heading": "Worked example",
            "body": "One GB is 1,000,000,000 bytes. Dividing by 1,073,741,824 bytes per GiB gives approximately 0.931322574615 GiB. In the reverse direction, one GiB equals 1.073741824 GB. One MiB is 1,048,576 bytes or 8,388,608 bits. An amount reported in bits is eight times its byte count; this factor is separate from decimal-versus-binary prefixes."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "Input values are zero or at least 1e-12 and at most 1e18 in the selected source unit. Fractional bytes and bits are permitted for mathematical conversion, even though an individual stored bit is discrete. Computations use floating-point numbers, and displayed results use up to 12 significant digits. This tool does not estimate formatted or usable disk capacity, file-system overhead, reserved storage, compression, download speed or transfer time. Unit labels alone cannot reveal a vendor’s intended convention."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Are GB and GiB equal? No. GB is 1,000,000,000 bytes; GiB is 1,073,741,824 bytes.\n\nHow many bits are in one byte? Eight.\n\nDoes this calculate internet speed? No. It converts an amount of data, not data per second.\n\nDoes Swap convert the input value automatically? No. It reverses unit selections while keeping the number.\n\nWhy does my usable disk space differ? File-system and reserved-space effects are outside this conversion."
          }
        ],
        "seo_title": "Data Storage Converter – Formulas & Examples | RapidCalc",
        "seo_description": "Convert bits, bytes, decimal kB/MB/GB/TB and binary KiB/MiB/GiB/TiB with explicit definitions, all-unit results and CSV.",
        "description": "Convert bits, bytes, decimal kB/MB/GB/TB and binary KiB/MiB/GiB/TiB with explicit definitions, all-unit results and CSV."
      },
      "after": {
        "sections": [
          {
            "heading": "Select decimal or binary storage units",
            "body": "Enter a nonnegative data amount, choose its unit and choose the destination unit. The main result follows the selected destination, while the table shows all ten supported units.\n\nSwap exchanges the unit selections and keeps the entered number. Decimal units and binary units are deliberately labeled separately.\n\nUse GB when the value means one billion bytes, and GiB when it means 1,073,741,824 bytes. This converter handles storage amounts rather than network rates."
          },
          {
            "heading": "Data-unit conversion factors",
            "body": "Converted amount = input × source bytes per unit / destination bytes per unit.\n\nFirst convert the input to bytes by multiplying it by the source-unit factor. Divide that byte total by the destination-unit factor.\n\nOne byte is eight bits. Decimal kB, MB, GB and TB use powers of 1,000.\n\nBinary KiB, MiB, GiB and TiB use powers of 1,024. These definitions make the conversion explicit without assuming that a product label using GB actually intended a binary unit."
          },
          {
            "heading": "Example: GB, GiB and byte counts",
            "body": "One GB is 1,000,000,000 bytes. Dividing by 1,073,741,824 bytes per GiB gives approximately 0.931322574615 GiB.\n\nIn the reverse direction, one GiB equals 1.073741824 GB. One MiB is 1,048,576 bytes or 8,388,608 bits.\n\nAn amount reported in bits is eight times its byte count; this factor is separate from decimal-versus-binary prefixes."
          },
          {
            "heading": "Storage amounts and usable capacity",
            "body": "Input values are zero or at least 1e-12 and at most 1e18 in the selected source unit. Fractional bytes and bits are permitted for mathematical conversion, even though an individual stored bit is discrete.\n\nComputations use floating-point numbers, and displayed results use up to 12 significant digits. This tool does not estimate formatted or usable disk capacity, file-system overhead, reserved storage, compression, download speed or transfer time.\n\nUnit labels alone cannot reveal a vendor’s intended convention."
          },
          {
            "heading": "Example: another capacity comparison",
            "body": "For 500 GB, the byte amount is 500,000,000,000. Dividing by 1,073,741,824 gives approximately 465.661287308 GiB.\n\nNo bytes have disappeared in this conversion: the two numbers use units of different sizes. Formatting overhead and reserved storage would be additional effects rather than part of this mathematical unit change."
          },
          {
            "heading": "Why capacity labels can show different numbers",
            "body": "A decimal gigabyte and a binary gibibyte are unequal units. Read the unit convention before interpreting a difference as missing capacity.\n\nThe converter makes that distinction explicit rather than guessing what a particular operating system or product meant by a label.\n\nStart from an actual byte count when available. It is a common reference for comparing decimal and binary expressions.\n\nA byte count alone still does not tell you how much space is available to a user after system reservations or file-system structures."
          },
          {
            "heading": "Bits, bytes and data rates",
            "body": "One byte contains eight bits, so 100 bytes is 800 bits. Uppercase B is commonly used for bytes and lowercase b for bits, but this tool spells out the bit option to avoid relying only on capitalization.\n\nAn amount of data is different from a rate such as megabits per second. Converting a file size does not predict download duration.\n\nA duration calculation also needs a compatible transfer rate and an assumption about effective throughput."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Are GB and GiB equal?\nNo. GB is 1,000,000,000 bytes; GiB is 1,073,741,824 bytes.\n\nHow many bits are in one byte?\nEight.\n\nDoes this calculate internet speed?\nNo. It converts an amount of data, not data per second.\n\nDoes Swap convert the input value automatically?\nNo. It reverses unit selections while keeping the number.\n\nWhy does my usable disk space differ?\nFile-system and reserved-space effects are outside this conversion.\n\nDid bytes disappear when GB became a smaller GiB number?\nNo. A GiB is a larger unit, so fewer units express the same byte count.\n\nCan this turn Mbps into MB?\nNo. A data rate needs a duration before it describes an amount."
          }
        ],
        "seo_title": "Data Storage Converter: Bits, Bytes, GB & GiB | RapidCalc",
        "seo_description": "Convert bits, bytes, decimal kB/MB/GB/TB and binary KiB/MiB/GiB/TiB with explicit definitions, all-unit results and CSV.",
        "description": "Convert bits, bytes, decimal kB/MB/GB/TB and binary KiB/MiB/GiB/TiB with explicit definitions, all-unit results and CSV."
      }
    },
    {
      "slug": "mulch-calculator",
      "engine": "mulch",
      "title": "Mulch Calculator",
      "batch": 91,
      "before": {
        "sections": [
          {
            "heading": "How to use this calculator",
            "body": "Choose a rectangular or circular area and enter its dimensions. For a circle, enter the full diameter rather than the radius. Choose meters or feet for the horizontal dimensions and centimeters or inches for depth. Enter any extra allowance you want to include, then enter the volume stated on your bag. Results show adjusted volume in cubic meters, cubic yards, cubic feet and liters, plus the number of whole bags. The dimensions and depth describe one uniform layer."
          },
          {
            "heading": "Formula and method",
            "body": "Rectangle area A = length × width. Circle area A = π × (diameter/2)². Base volume V = area × depth, using compatible units. Adjusted volume = V × (1 + allowance/100). Whole bags = adjusted volume divided by volume per bag, rounded upward. The inch is 0.0254 meters, the foot is 0.3048 meters, the yard is 0.9144 meters and one liter is 0.001 cubic meters. Bag size is a volume, not a weight."
          },
          {
            "heading": "Worked example",
            "body": "A rectangle 5 meters long and 4 meters wide has an area of 20 square meters. At a depth of 5 centimeters, the base volume is 20 × 0.05 = 1 cubic meter. With no extra allowance, that equals 1,000 liters. Using 50-liter bags requires 20 whole bags. If you choose a 10% allowance, the adjusted quantity is 1.1 cubic meters or 22 of those bags. The chosen depth is an example for demonstrating arithmetic."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "The model assumes level horizontal area and uniform depth. It does not account automatically for irregular beds, slopes, obstacles, compaction, settling, decomposition or variable product coverage. Divide an irregular bed into simpler shapes and calculate the parts separately. Area overlap must be handled in your measurements. No planting-depth recommendation, tree-clearance recommendation, material mass, price or delivery charge is provided. Required volume and bag count are limited to one billion. Zero area or zero depth gives zero bags; volume per bag must remain positive."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Can I enter feet with depth in inches? Yes. The tool converts them to compatible units.\n\nIs the circle measurement a radius? No. Enter the full diameter.\n\nDoes it recommend a depth? No. Use a depth suitable for your project and material.\n\nWhy are bags rounded upward? A fraction of the entered bag volume still requires another whole bag.\n\nDoes volume tell me the weight? No. Weight also depends on density and moisture."
          }
        ],
        "seo_title": "Mulch Calculator – Formulas & Examples | RapidCalc",
        "seo_description": "Estimate mulch volume for rectangular or circular areas, with metric/US units, an editable extra allowance and whole-bag quantities.",
        "description": "Estimate mulch volume for rectangular or circular areas, with metric/US units, an editable extra allowance and whole-bag quantities."
      },
      "after": {
        "sections": [
          {
            "heading": "Measure a mulch-covered area",
            "body": "Choose a rectangular or circular area and enter its dimensions. For a circle, enter the full diameter rather than the radius.\n\nChoose meters or feet for the horizontal dimensions and centimeters or inches for depth. Enter any extra allowance you want to include, then enter the volume stated on your bag.\n\nResults show adjusted volume in cubic meters, cubic yards, cubic feet and liters, plus the number of whole bags. The dimensions and depth describe one uniform layer."
          },
          {
            "heading": "Mulch volume and bag-count formulas",
            "body": "Volume = covered area × layer depth. Whole bags = ceiling[adjusted volume / bag volume].\n\nRectangle area A = length × width. Circle area A = π × (diameter/2)².\n\nBase volume V = area × depth, using compatible units. Adjusted volume = V × (1 + allowance/100).\n\nWhole bags = adjusted volume divided by volume per bag, rounded upward. The inch is 0.0254 meters, the foot is 0.3048 meters, the yard is 0.9144 meters and one liter is 0.001 cubic meters.\n\nBag size is a volume, not a weight."
          },
          {
            "heading": "Example: bulk volume and whole bags",
            "body": "A rectangle 5 meters long and 4 meters wide has an area of 20 square meters. At a depth of 5 centimeters, the base volume is 20 × 0.05 = 1 cubic meter.\n\nWith no extra allowance, that equals 1,000 liters. Using 50-liter bags requires 20 whole bags.\n\nIf you choose a 10% allowance, the adjusted quantity is 1.1 cubic meters or 22 of those bags. The chosen depth is an example for demonstrating arithmetic."
          },
          {
            "heading": "Coverage assumptions for a mulch estimate",
            "body": "The model assumes level horizontal area and uniform depth. It does not account automatically for irregular beds, slopes, obstacles, compaction, settling, decomposition or variable product coverage.\n\nDivide an irregular bed into simpler shapes and calculate the parts separately. Area overlap must be handled in your measurements.\n\nNo planting-depth recommendation, tree-clearance recommendation, material mass, price or delivery charge is provided. Required volume and bag count are limited to one billion.\n\nZero area or zero depth gives zero bags; volume per bag must remain positive."
          },
          {
            "heading": "Example: another bag and bulk estimate",
            "body": "A 12 ft by 8 ft rectangle covered to a depth of 3 inches has volume 12 × 8 × (3/12) = 24 cubic feet. At 2 cubic feet per bag, it requires 12 bags before an extra allowance.\n\nThe same volume is 24/27, or about 0.888889 cubic yards. The selected depth is an example, not a planting recommendation."
          },
          {
            "heading": "Bulk delivery and bagged quantities",
            "body": "Bulk material may be quoted in cubic yards while bags show liters or cubic feet. Compare volumes in a common unit before comparing quantities.\n\nA cubic yard is 27 cubic feet, not three cubic feet, because all three dimensions are cubed.\n\nThe whole-bag result rounds upward after applying the allowance. For a bulk order, the unrounded volume is a better starting quantity than multiplying the rounded bag count back by bag volume.\n\nSupplier package sizes and delivery increments remain separate decisions."
          },
          {
            "heading": "Irregular beds and overlapping areas",
            "body": "Break an irregular bed into non-overlapping rectangles and circles that approximate the coverage you intend. Calculate the pieces with the same depth, then combine their volumes.\n\nAvoid counting an overlapping corner in two pieces.\n\nA uniform-depth estimate cannot show how material settles or redistributes. If your measured area excludes a tree opening or path, do not add that uncovered area back into the calculation.\n\nCheck measurements before changing the allowance to compensate for an unexplained discrepancy."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Can I enter feet with depth in inches?\nYes. The tool converts them to compatible units.\n\nIs the circle measurement a radius?\nNo. Enter the full diameter.\n\nDoes it recommend a depth?\nNo. Use a depth suitable for your project and material.\n\nWhy are bags rounded upward?\nA fraction of the entered bag volume still requires another whole bag.\n\nDoes volume tell me the weight?\nNo. Weight also depends on density and moisture.\n\nIs one cubic yard three cubic feet?\nNo. It is 27 cubic feet.\n\nShould I use rounded bag volume for a bulk estimate?\nUse the required volume directly; whole-bag rounding is specific to bag purchases."
          }
        ],
        "seo_title": "Mulch Calculator: Cubic Yards, Volume & Whole Bags | RapidCalc",
        "seo_description": "Estimate mulch volume for rectangular or circular areas, with metric/US units, an editable extra allowance and whole-bag quantities.",
        "description": "Estimate mulch volume for rectangular or circular areas, with metric/US units, an editable extra allowance and whole-bag quantities."
      }
    },
    {
      "slug": "acceleration-calculator",
      "engine": "acceleration",
      "title": "Acceleration Calculator",
      "batch": 91,
      "before": {
        "sections": [
          {
            "heading": "How to use this calculator",
            "body": "Choose the quantity to solve and enter the remaining values. The initial velocity is always used. Select a unit independently for each velocity, elapsed time and acceleration. Choose a positive direction on one axis and use signs consistently. Values in opposite directions must carry opposite signs. The acceleration mode reports an interval average; final-velocity and time modes use a constant-acceleration model. Only the fields needed for the selected mode are active."
          },
          {
            "heading": "Formula and method",
            "body": "Average acceleration a = (v − u)/t, where u is initial velocity, v is final velocity and t is elapsed time. For constant acceleration, v = u + at and t = (v − u)/a. Velocity units are converted to meters per second, time to seconds and acceleration to meters per second squared before calculation. The tool supports meters per second, kilometers per hour, miles per hour and feet per second. One standard gravity is defined here as 9.80665 m/s²."
          },
          {
            "heading": "Worked example",
            "body": "Starting at 0 m/s and reaching 20 m/s over 5 seconds gives (20 − 0)/5 = 4 m/s² average acceleration. Under constant acceleration of 4 m/s² for 5 seconds, an initial velocity of 0 m/s produces a final velocity of 20 m/s. In a signed example, moving from -20 m/s to -10 m/s in 5 seconds gives +2 m/s²: the acceleration is positive while the object’s speed decreases. Direction therefore matters."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "Time must be positive when dividing velocity change by time. Final-velocity mode permits zero time and returns the initial velocity. Time mode requires nonzero acceleration; zero acceleration cannot determine a unique elapsed time, including when the velocities match. A computed negative time is rejected as inconsistent with a nonnegative elapsed interval. The model covers one-dimensional classical motion and does not calculate changing acceleration, force, distance, drag, rotational motion or relativistic effects. Standard gravity is a conversion convention rather than local measured gravity."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Does negative acceleration always mean slowing down? No. Compare acceleration direction with velocity direction.\n\nCan I use different velocity units? Yes. Each velocity is converted before solving.\n\nIs the acceleration always constant? The acceleration mode computes an interval average; the other modes assume it is constant.\n\nWhy is zero acceleration rejected in time mode? It cannot determine a unique elapsed time.\n\nDoes this calculate stopping distance? No. Distance is outside this calculator."
          }
        ],
        "seo_title": "Acceleration Calculator – Formulas & Examples | RapidCalc",
        "seo_description": "Calculate average acceleration, final velocity or elapsed time with signed one-dimensional velocities, explicit units, formulas and CSV.",
        "description": "Calculate average acceleration, final velocity or elapsed time with signed one-dimensional velocities, explicit units, formulas and CSV."
      },
      "after": {
        "sections": [
          {
            "heading": "Choose an acceleration calculation",
            "body": "Choose the quantity to solve and enter the remaining values. The initial velocity is always used.\n\nSelect a unit independently for each velocity, elapsed time and acceleration. Choose a positive direction on one axis and use signs consistently.\n\nValues in opposite directions must carry opposite signs. The acceleration mode reports an interval average; final-velocity and time modes use a constant-acceleration model.\n\nOnly the fields needed for the selected mode are active."
          },
          {
            "heading": "Velocity-change and time formulas",
            "body": "Average a = (v − u)/t. For constant acceleration, v = u + at.\n\nAverage acceleration a = (v − u)/t, where u is initial velocity, v is final velocity and t is elapsed time. For constant acceleration, v = u + at and t = (v − u)/a.\n\nVelocity units are converted to meters per second, time to seconds and acceleration to meters per second squared before calculation. The tool supports meters per second, kilometers per hour, miles per hour and feet per second.\n\nOne standard gravity is defined here as 9.80665 m/s²."
          },
          {
            "heading": "Example: acceleration with signed velocities",
            "body": "Starting at 0 m/s and reaching 20 m/s over 5 seconds gives (20 − 0)/5 = 4 m/s² average acceleration. Under constant acceleration of 4 m/s² for 5 seconds, an initial velocity of 0 m/s produces a final velocity of 20 m/s.\n\nIn a signed example, moving from -20 m/s to -10 m/s in 5 seconds gives +2 m/s²: the acceleration is positive while the object’s speed decreases. Direction therefore matters."
          },
          {
            "heading": "One-axis constant-acceleration scope",
            "body": "Time must be positive when dividing velocity change by time. Final-velocity mode permits zero time and returns the initial velocity.\n\nTime mode requires nonzero acceleration; zero acceleration cannot determine a unique elapsed time, including when the velocities match. A computed negative time is rejected as inconsistent with a nonnegative elapsed interval.\n\nThe model covers one-dimensional classical motion and does not calculate changing acceleration, force, distance, drag, rotational motion or relativistic effects. Standard gravity is a conversion convention rather than local measured gravity."
          },
          {
            "heading": "Example: another mixed-unit calculation",
            "body": "A velocity change from 36 km/h to 72 km/h is from 10 m/s to 20 m/s. Over five seconds, average acceleration is (20 − 10)/5 = 2 m/s².\n\nSubtracting 72 − 36 and labeling the quotient m/s² would mix units. Normalize velocity units before interpreting the result."
          },
          {
            "heading": "Acceleration is not the same as speed",
            "body": "Speed describes the magnitude of velocity; acceleration describes how velocity changes with time. An object can have a large velocity and zero acceleration if that velocity remains constant over the interval.\n\nThe sign of acceleration must be interpreted with the sign of velocity. A negative acceleration can increase speed when the object is already moving in the negative direction.\n\nChoose a positive axis once, then keep both endpoint velocities consistent with it."
          },
          {
            "heading": "Average acceleration and an assumed constant value",
            "body": "Two endpoint velocities and elapsed time determine an interval average even if acceleration varied in between. They do not reveal every intermediate value or the highest acceleration reached.\n\nSolving for final velocity or time with one acceleration value uses a constant-acceleration model. A result from that rearrangement should not be treated as a measured trajectory when the actual acceleration varies.\n\nThe calculator does not recover variation from endpoint data."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Does negative acceleration always mean slowing down?\nNo. Compare acceleration direction with velocity direction.\n\nCan I use different velocity units?\nYes. Each velocity is converted before solving.\n\nIs the acceleration always constant?\nThe acceleration mode computes an interval average; the other modes assume it is constant.\n\nWhy is zero acceleration rejected in time mode?\nIt cannot determine a unique elapsed time.\n\nDoes this calculate stopping distance?\nNo. Distance is outside this calculator.\n\nCan an object have high speed and zero acceleration?\nYes, if its velocity remains constant.\n\nDo two velocity readings reveal peak acceleration?\nNo. They determine only the average across the measured interval."
          }
        ],
        "seo_title": "Acceleration Calculator: Velocity Change, Time & Units | RapidCalc",
        "seo_description": "Calculate average acceleration, final velocity or elapsed time with signed one-dimensional velocities, explicit units, formulas and CSV.",
        "description": "Calculate average acceleration, final velocity or elapsed time with signed one-dimensional velocities, explicit units, formulas and CSV."
      }
    },
    {
      "slug": "slope-calculator",
      "engine": "slope",
      "title": "Slope Calculator",
      "batch": 92,
      "before": {
        "sections": [
          {
            "heading": "How to use this calculator",
            "body": "Enter the x and y coordinates of two distinct points. Signed and decimal coordinates are supported. The main result is the line slope, with additional rows for changes in x and y, the y-intercept, a line equation, inclination and point-to-point distance. The order of the two points does not change the line slope. Use a consistent coordinate system and matching axis units if you want the angle and distance to have their usual geometric meanings."
          },
          {
            "heading": "Formula and method",
            "body": "For points (x₁, y₁) and (x₂, y₂), slope m = (y₂ − y₁)/(x₂ − x₁). For a nonvertical line, the y-intercept is b = y₁ − mx₁ and the line is y = mx + b. Distance is √[(x₂ − x₁)² + (y₂ − y₁)²]. Inclination uses arctan(m), adjusted into the range from 0° up to but excluding 180°. It describes the line, not a directed movement from point one to point two."
          },
          {
            "heading": "Worked example",
            "body": "Points (1, 2) and (4, 8) give a change in y of 6 and a change in x of 3, so slope is 2. The y-intercept is 2 − 2 × 1 = 0 and the equation is y = 2x. Points (1, 5) and (4, 5) instead give slope zero and the horizontal line y = 5. Points with the same x and different y values define a vertical line."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "A vertical line has undefined slope because its change in x is zero. Its equation is x = constant; it has no unique y-intercept when it is the y-axis, and no y-intercept otherwise. Identical points are rejected because one point does not determine a unique line. Inputs use floating-point numbers with coordinate magnitudes up to one trillion. Displayed values use up to 12 significant digits. Closely spaced large coordinates may lose precision. This is a two-point calculation rather than a regression or uncertainty estimate."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Can the slope be negative? Yes. The line falls as x increases.\n\nWhat does a zero slope mean? The line is horizontal.\n\nWhy is a vertical slope undefined? Its change in x is zero.\n\nCan I enter identical points? No. They do not define a unique line.\n\nDoes reversing the points change the slope? No. Both coordinate differences change sign together."
          }
        ],
        "seo_title": "Slope Calculator – Formulas & Examples | RapidCalc",
        "seo_description": "Find slope, line equation, y-intercept, inclination and distance from two points, including horizontal and vertical cases.",
        "description": "Find slope, line equation, y-intercept, inclination and distance from two points, including horizontal and vertical cases."
      },
      "after": {
        "sections": [
          {
            "heading": "Enter two points on a line",
            "body": "Enter the x and y coordinates of two distinct points. Signed and decimal coordinates are supported.\n\nThe main result is the line slope, with additional rows for changes in x and y, the y-intercept, a line equation, inclination and point-to-point distance. The order of the two points does not change the line slope.\n\nUse a consistent coordinate system and matching axis units if you want the angle and distance to have their usual geometric meanings."
          },
          {
            "heading": "Slope and intercept formulas",
            "body": "m = (y₂ − y₁)/(x₂ − x₁); b = y₁ − mx₁ for a nonvertical line.\n\nFor points (x₁, y₁) and (x₂, y₂), slope m = (y₂ − y₁)/(x₂ − x₁). For a nonvertical line, the y-intercept is b = y₁ − mx₁ and the line is y = mx + b.\n\nDistance is √[(x₂ − x₁)² + (y₂ − y₁)²]. Inclination uses arctan(m), adjusted into the range from 0° up to but excluding 180°.\n\nIt describes the line, not a directed movement from point one to point two."
          },
          {
            "heading": "Example: rising, level and vertical lines",
            "body": "Points (1, 2) and (4, 8) give a change in y of 6 and a change in x of 3, so slope is 2. The y-intercept is 2 − 2 × 1 = 0 and the equation is y = 2x.\n\nPoints (1, 5) and (4, 5) instead give slope zero and the horizontal line y = 5. Points with the same x and different y values define a vertical line."
          },
          {
            "heading": "Coordinate precision and geometric meaning",
            "body": "A vertical line has undefined slope because its change in x is zero. Its equation is x = constant; it has no unique y-intercept when it is the y-axis, and no y-intercept otherwise.\n\nIdentical points are rejected because one point does not determine a unique line. Inputs use floating-point numbers with coordinate magnitudes up to one trillion.\n\nDisplayed values use up to 12 significant digits. Closely spaced large coordinates may lose precision.\n\nThis is a two-point calculation rather than a regression or uncertainty estimate."
          },
          {
            "heading": "Example: another negative-slope line",
            "body": "For (0, 5) and (4, 1), rise is -4 and run is 4. Slope is -1, intercept is 5 and the line is y = -x + 5.\n\nReversing the points makes rise +4 and run -4, keeping slope -1. Distance is √32 in compatible coordinate units."
          },
          {
            "heading": "Rise over run and percent grade",
            "body": "Slope is change in the vertical coordinate divided by change in the horizontal coordinate. When both axes use compatible spatial units, multiplying a slope by 100 expresses percent grade.\n\nA slope of 0.25 corresponds to a 25% rise-to-run ratio, not a 25-degree angle.\n\nFor a graph of quantities with different units, slope carries their unit ratio. A distance-time graph can therefore have a slope measured in distance per time.\n\nThe geometric inclination assumes compatible axis scaling; changing a plotted scale changes how steep the line looks."
          },
          {
            "heading": "Line equations and special cases",
            "body": "A finite slope and intercept describe the infinite line through the two points, while endpoint distance describes only the segment. Extending the equation does not create additional measured observations.\n\nA horizontal line has one constant y value and zero slope. A vertical line has one constant x value and cannot be written as a finite y = mx + b relationship.\n\nThe undefined slope is a geometric special case, not a missing decimal value that should be replaced by zero."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Can the slope be negative?\nYes. The line falls as x increases.\n\nWhat does a zero slope mean?\nThe line is horizontal.\n\nWhy is a vertical slope undefined?\nIts change in x is zero.\n\nCan I enter identical points?\nNo. They do not define a unique line.\n\nDoes reversing the points change the slope?\nNo. Both coordinate differences change sign together.\n\nIs 25% grade the same as 25 degrees?\nNo. Percent grade is 100 times rise/run; angle uses an arctangent.\n\nDoes the line equation describe only the segment?\nIt describes the whole line; the distance row describes the endpoint segment."
          }
        ],
        "seo_title": "Slope Calculator: Two Points, Equation & Intercept | RapidCalc",
        "seo_description": "Find slope, line equation, y-intercept, inclination and distance from two points, including horizontal and vertical cases.",
        "description": "Find slope, line equation, y-intercept, inclination and distance from two points, including horizontal and vertical cases."
      }
    },
    {
      "slug": "business-days-calculator",
      "engine": "businessdays",
      "title": "Business Days Calculator",
      "batch": 92,
      "before": {
        "sections": [
          {
            "heading": "How to use this calculator",
            "body": "Choose a start date and an end date, select the weekend pattern to exclude, and decide whether each endpoint should count. By default, the start date is excluded and the end date is included. Results show selected calendar dates, excluded weekend dates and business days. Choose No weekend exclusions to count all selected calendar dates. This calculator uses a configurable workweek, rather than assuming that every organization follows the same schedule."
          },
          {
            "heading": "Formula and method",
            "body": "Begin with the date interval after applying the endpoint choices. Count dates whose weekday is not in the selected weekend set. Each complete seven-day block contributes the same number of business days; any remaining dates are checked individually. Business days = selected calendar dates − excluded weekend dates. Weekend choices are Saturday/Sunday, Sunday only, Friday/Saturday, or none. Public holidays and other closures are not subtracted."
          },
          {
            "heading": "Worked example",
            "body": "From Monday 9 November 2026 to Monday 16 November 2026, excluding the start and including the end gives seven calendar dates. With Saturday and Sunday excluded, five business days remain. Including both endpoints gives eight calendar dates and six business days. If the two chosen dates are the same, that date counts only when both endpoint options include it, and it still must pass the selected weekday rule."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "Dates use the Gregorian calendar from 1600 through 2400. Leap years are validated, including century rules. End dates before start dates are rejected rather than assigned a negative count. The calculation uses date-only UTC arithmetic, so local daylight-saving transitions do not add or remove dates. It does not access national holiday calendars, legal deadline rules, bank closures, individual leave or company schedules. Use the result only as the weekday count described by your selections."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Are public holidays excluded? No. Only the selected weekend days are removed.\n\nIs the start date included by default? No. The end date is included by default.\n\nCan I choose a different weekend? Yes. Four patterns are provided.\n\nDoes daylight saving affect the result? No. The model counts calendar dates without clock times.\n\nCan it determine a legal filing deadline? No. Jurisdiction-specific rules and holidays are not modeled."
          }
        ],
        "seo_title": "Business Days Calculator – Formulas & Examples | RapidCalc",
        "seo_description": "Count business days between dates with configurable weekends and endpoint inclusion. Public holidays are explicitly not excluded.",
        "description": "Count business days between dates with configurable weekends and endpoint inclusion. Public holidays are explicitly not excluded."
      },
      "after": {
        "sections": [
          {
            "heading": "Choose a date interval and workweek",
            "body": "Choose a start date and an end date, select the weekend pattern to exclude, and decide whether each endpoint should count. By default, the start date is excluded and the end date is included.\n\nResults show selected calendar dates, excluded weekend dates and business days. Choose No weekend exclusions to count all selected calendar dates.\n\nThis calculator uses a configurable workweek, rather than assuming that every organization follows the same schedule."
          },
          {
            "heading": "Business-day counting method",
            "body": "Business days = selected calendar dates − dates on the excluded weekend pattern.\n\nBegin with the date interval after applying the endpoint choices. Count dates whose weekday is not in the selected weekend set.\n\nEach complete seven-day block contributes the same number of business days; any remaining dates are checked individually. Business days = selected calendar dates − excluded weekend dates.\n\nWeekend choices are Saturday/Sunday, Sunday only, Friday/Saturday, or none. Public holidays and other closures are not subtracted."
          },
          {
            "heading": "Example: endpoint choices change the count",
            "body": "From Monday 9 November 2026 to Monday 16 November 2026, excluding the start and including the end gives seven calendar dates. With Saturday and Sunday excluded, five business days remain.\n\nIncluding both endpoints gives eight calendar dates and six business days. If the two chosen dates are the same, that date counts only when both endpoint options include it, and it still must pass the selected weekday rule."
          },
          {
            "heading": "Calendar validation and holiday exclusions",
            "body": "Dates use the Gregorian calendar from 1600 through 2400. Leap years are validated, including century rules.\n\nEnd dates before start dates are rejected rather than assigned a negative count. The calculation uses date-only UTC arithmetic, so local daylight-saving transitions do not add or remove dates.\n\nIt does not access national holiday calendars, legal deadline rules, bank closures, individual leave or company schedules. Use the result only as the weekday count described by your selections."
          },
          {
            "heading": "Example: another weekend interval",
            "body": "From Friday 13 November 2026 through Monday 16 November 2026, excluding Friday and including Monday leaves Saturday, Sunday and Monday. With Saturday/Sunday excluded, only Monday counts: one business day.\n\nIncluding Friday as well gives two. The same endpoint choices with no weekend exclusions count four calendar dates when both endpoints are included."
          },
          {
            "heading": "Business days versus calendar days",
            "body": "Calendar days include every selected date. Business days in this tool exclude only the weekend pattern you select.\n\nThe difference is therefore visible in the calendar-date and excluded-weekend rows, which help explain a surprising total.\n\nChoose the pattern that matches the schedule you intend to model. A Sunday-only exclusion and a Saturday/Sunday exclusion can produce different answers for the same interval.\n\nThis setting is a calculation choice, not a statement about a country’s official working week."
          },
          {
            "heading": "Deadlines and holiday calendars",
            "body": "A weekday count can help compare intervals, but a deadline rule may also exclude public holidays, move a due date or count its starting event differently. None of those rules is supplied by this calculator.\n\nFor a scheduling estimate, record the endpoint choices along with the number so someone else can reproduce it. If a known closure falls on a weekday, the displayed result will still include it.\n\nDo not subtract it twice when combining this count with a separate holiday list."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Are public holidays excluded?\nNo. Only the selected weekend days are removed.\n\nIs the start date included by default?\nNo. The end date is included by default.\n\nCan I choose a different weekend?\nYes. Four patterns are provided.\n\nDoes daylight saving affect the result?\nNo. The model counts calendar dates without clock times.\n\nCan it determine a legal filing deadline?\nNo. Jurisdiction-specific rules and holidays are not modeled.\n\nWhy do two weekday calculators differ by one?\nCheck whether each includes the starting and ending dates.\n\nWill a weekday public holiday be removed?\nNo. This calculator excludes selected weekends only."
          }
        ],
        "seo_title": "Business Days Calculator: Dates, Weekends & Endpoints | RapidCalc",
        "seo_description": "Count business days between dates with configurable weekends and endpoint inclusion. Public holidays are explicitly not excluded.",
        "description": "Count business days between dates with configurable weekends and endpoint inclusion. Public holidays are explicitly not excluded."
      }
    },
    {
      "slug": "energy-converter",
      "engine": "energyconvert",
      "title": "Energy Converter",
      "batch": 92,
      "before": {
        "sections": [
          {
            "heading": "How to use this calculator",
            "body": "Enter a nonnegative amount of energy and choose source and destination units. The main answer uses the destination unit, and the result table shows all eleven supported equivalents. The Swap button exchanges unit selections while retaining the entered number. Read calorie and BTU labels carefully: this converter uses a specific convention for each. You can enter zero. Nonzero inputs must be at least 1e-18 and no more than 1e18 in the chosen source unit."
          },
          {
            "heading": "Formula and method",
            "body": "Energy in joules = input × source factor. Destination amount = energy in joules / destination factor. One watt-hour is 3,600 joules and one kilowatt-hour is 3,600,000 joules. One thermochemical calorie is 4.184 joules, and one thermochemical kilocalorie is 4,184 joules. One erg is 1e-7 joules. One electronvolt is 1.602176634e-19 joules. The International Table BTU factor used here is 1,055.05585262 joules."
          },
          {
            "heading": "Worked example",
            "body": "One kilowatt-hour converts to 3,600 kilojoules or 3.6 megajoules. One kilocalorie converts to 4.184 kilojoules. Conversely, 4,184 joules is one thermochemical kilocalorie. A watt-hour is an amount of energy rather than an hourly rate: converting it to joules does not require entering an elapsed time. Computing power would require a separate energy/time relationship."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "This converter uses floating-point arithmetic and displays up to 12 significant digits. The supported energy amount may include fractional units. BTU and calorie conventions differ across references; International Table calories and thermochemical BTUs are not silently substituted for the selected definitions. This tool does not calculate efficiency losses, electricity prices, dietary needs, work schedules or equipment ratings. Energy and power are different quantities, so watts and kilowatts are not destination options."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Is kWh the same as kW? No. kWh is energy; kW is power.\n\nWhich calorie definition is used? Thermochemical: 1 cal = 4.184 J.\n\nWhich BTU definition is used? International Table BTU.\n\nDoes Swap change the entered number? No. It exchanges the source and destination units.\n\nDoes this calculate nutritional needs? No. It converts units only."
          }
        ],
        "seo_title": "Energy Converter – Formulas & Examples | RapidCalc",
        "seo_description": "Convert J, kJ, MJ, GJ, Wh, kWh, thermochemical calories, BTU IT, ergs and electronvolts with explicit definitions and CSV.",
        "description": "Convert J, kJ, MJ, GJ, Wh, kWh, thermochemical calories, BTU IT, ergs and electronvolts with explicit definitions and CSV."
      },
      "after": {
        "sections": [
          {
            "heading": "Choose an energy unit and convention",
            "body": "Enter a nonnegative amount of energy and choose source and destination units. The main answer uses the destination unit, and the result table shows all eleven supported equivalents.\n\nThe Swap button exchanges unit selections while retaining the entered number. Read calorie and BTU labels carefully: this converter uses a specific convention for each.\n\nYou can enter zero. Nonzero inputs must be at least 1e-18 and no more than 1e18 in the chosen source unit."
          },
          {
            "heading": "Energy conversion formula",
            "body": "Converted energy = input × source joules per unit / destination joules per unit.\n\nEnergy in joules = input × source factor. Destination amount = energy in joules / destination factor.\n\nOne watt-hour is 3,600 joules and one kilowatt-hour is 3,600,000 joules. One thermochemical calorie is 4.184 joules, and one thermochemical kilocalorie is 4,184 joules.\n\nOne erg is 1e-7 joules. One electronvolt is 1.602176634e-19 joules.\n\nThe International Table BTU factor used here is 1,055.05585262 joules."
          },
          {
            "heading": "Example: electricity and heat units",
            "body": "One kilowatt-hour converts to 3,600 kilojoules or 3.6 megajoules. One kilocalorie converts to 4.184 kilojoules.\n\nConversely, 4,184 joules is one thermochemical kilocalorie. A watt-hour is an amount of energy rather than an hourly rate: converting it to joules does not require entering an elapsed time.\n\nComputing power would require a separate energy/time relationship."
          },
          {
            "heading": "Energy quantities and definition choices",
            "body": "This converter uses floating-point arithmetic and displays up to 12 significant digits. The supported energy amount may include fractional units.\n\nBTU and calorie conventions differ across references; International Table calories and thermochemical BTUs are not silently substituted for the selected definitions. This tool does not calculate efficiency losses, electricity prices, dietary needs, work schedules or equipment ratings.\n\nEnergy and power are different quantities, so watts and kilowatts are not destination options."
          },
          {
            "heading": "Example: another energy-unit conversion",
            "body": "An energy amount of 0.5 kWh is 0.5 × 3,600,000 = 1,800,000 J, or 1,800 kJ. Dividing by 4,184 gives about 430.210325 kcal under the thermochemical convention.\n\nThis is a conversion of one energy amount, not a claim about how much useful work a device will deliver."
          },
          {
            "heading": "Which energy unit should you compare?",
            "body": "Use a common unit to compare quantities expressed in different conventions. Joules provide the common intermediate, while kWh can be convenient for electrical energy and kJ for a smaller metric expression.\n\nThe choice changes the number of units, not the energy represented.\n\nCalorie labels need care. A kilocalorie is one thousand thermochemical calories in this tool.\n\nDifferent historical calorie and BTU definitions exist, so select the convention identified by the source rather than treating every similarly named unit as identical."
          },
          {
            "heading": "Energy conversion does not determine efficiency",
            "body": "Converting input electrical energy to joules does not establish the useful heat, mechanical output or stored energy after losses. Those depend on the system and the boundary being measured.\n\nSimilarly, a unit conversion between joules and kilocalories does not make a dietary recommendation. The converter expresses quantities mathematically.\n\nIf you are comparing measured inputs and outputs, label them separately and keep any efficiency calculation outside the conversion itself."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Is kWh the same as kW?\nNo. kWh is energy; kW is power.\n\nWhich calorie definition is used?\nThermochemical: 1 cal = 4.184 J.\n\nWhich BTU definition is used?\nInternational Table BTU.\n\nDoes Swap change the entered number?\nNo. It exchanges the source and destination units.\n\nDoes this calculate nutritional needs?\nNo. It converts units only.\n\nDoes converting kWh to joules include device losses?\nNo. It changes units only.\n\nAre cal and kcal interchangeable?\nNo. One thermochemical kcal is 1,000 thermochemical cal."
          }
        ],
        "seo_title": "Energy Converter: Joules, kWh, Calories & BTU | RapidCalc",
        "seo_description": "Convert J, kJ, MJ, GJ, Wh, kWh, thermochemical calories, BTU IT, ergs and electronvolts with explicit definitions and CSV.",
        "description": "Convert J, kJ, MJ, GJ, Wh, kWh, thermochemical calories, BTU IT, ergs and electronvolts with explicit definitions and CSV."
      }
    },
    {
      "slug": "asphalt-calculator",
      "engine": "asphalt",
      "title": "Asphalt Calculator",
      "batch": 92,
      "before": {
        "sections": [
          {
            "heading": "How to use this calculator",
            "body": "Enter either rectangular length and width or an already measured area. Choose the layer thickness and its unit, then enter a bulk density suitable for the material and condition you are estimating. An optional extra allowance increases the calculated quantity by your chosen percentage. Results show base and adjusted volume, kilograms, pounds, metric tonnes and US short tons. The density field is editable; its initial value is an arithmetic example rather than a project specification."
          },
          {
            "heading": "Formula and method",
            "body": "Base volume = area × thickness. Adjusted volume = base volume × (1 + extra allowance/100). Estimated mass = adjusted volume × bulk density. Convert all dimensions to compatible units first. One metric tonne is 1,000 kilograms; one US short ton is 2,000 international pounds, or 907.18474 kilograms. These two ton conventions are different and are labeled separately. A density entered in pounds per cubic foot is converted to kilograms per cubic meter before multiplying."
          },
          {
            "heading": "Worked example",
            "body": "A 10 m by 5 m rectangle has 50 m² of area. At a uniform thickness of 5 cm, the volume is 50 × 0.05 = 2.5 m³. With an entered density of 2,400 kg/m³ and no allowance, estimated mass is 6,000 kg, or 6 metric tonnes. A 10% extra allowance increases the estimate to 6.6 metric tonnes. These numbers demonstrate the formula and do not select a pavement thickness, density or purchase quantity for a real site."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "Bulk density depends on the mix and its condition. Match your density input to the volume being modeled; the calculator does not automatically convert loose material to compacted layer volume. It assumes uniform thickness over a level measured area. Slope, irregular boundaries, voids, variable thickness, compaction, truck loads, price and delivery are not inferred. Zero area or thickness gives zero mass. Computational limits are not engineering limits. This estimate does not establish pavement design or structural adequacy."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Is a metric tonne the same as a US ton? No. This tool shows both with explicit labels.\n\nDoes it apply a compaction factor? No. Match your density to the intended layer condition.\n\nIs the default density guaranteed? No. It is an editable example.\n\nCan I enter an area directly? Yes. Select Measured area.\n\nDoes it calculate project cost? No. It estimates volume and mass."
          }
        ],
        "seo_title": "Asphalt Calculator – Formulas & Examples | RapidCalc",
        "seo_description": "Estimate asphalt volume and mass from area, thickness and your bulk density, with metric tonnes, US short tons and CSV.",
        "description": "Estimate asphalt volume and mass from area, thickness and your bulk density, with metric tonnes, US short tons and CSV."
      },
      "after": {
        "sections": [
          {
            "heading": "Enter asphalt area, thickness and density",
            "body": "Enter either rectangular length and width or an already measured area. Choose the layer thickness and its unit, then enter a bulk density suitable for the material and condition you are estimating.\n\nAn optional extra allowance increases the calculated quantity by your chosen percentage. Results show base and adjusted volume, kilograms, pounds, metric tonnes and US short tons.\n\nThe density field is editable; its initial value is an arithmetic example rather than a project specification."
          },
          {
            "heading": "Asphalt volume-to-mass formula",
            "body": "Estimated mass = area × layer thickness × (1 + allowance/100) × bulk density.\n\nBase volume = area × thickness. Adjusted volume = base volume × (1 + extra allowance/100).\n\nEstimated mass = adjusted volume × bulk density. Convert all dimensions to compatible units first.\n\nOne metric tonne is 1,000 kilograms; one US short ton is 2,000 international pounds, or 907.18474 kilograms. These two ton conventions are different and are labeled separately.\n\nA density entered in pounds per cubic foot is converted to kilograms per cubic meter before multiplying."
          },
          {
            "heading": "Example: a layer estimate in tonnes",
            "body": "A 10 m by 5 m rectangle has 50 m² of area. At a uniform thickness of 5 cm, the volume is 50 × 0.05 = 2.5 m³.\n\nWith an entered density of 2,400 kg/m³ and no allowance, estimated mass is 6,000 kg, or 6 metric tonnes. A 10% extra allowance increases the estimate to 6.6 metric tonnes.\n\nThese numbers demonstrate the formula and do not select a pavement thickness, density or purchase quantity for a real site."
          },
          {
            "heading": "Density, layer condition and estimate limits",
            "body": "Bulk density depends on the mix and its condition. Match your density input to the volume being modeled; the calculator does not automatically convert loose material to compacted layer volume.\n\nIt assumes uniform thickness over a level measured area. Slope, irregular boundaries, voids, variable thickness, compaction, truck loads, price and delivery are not inferred.\n\nZero area or thickness gives zero mass. Computational limits are not engineering limits.\n\nThis estimate does not establish pavement design or structural adequacy."
          },
          {
            "heading": "Example: another layer mass estimate",
            "body": "For 100 m² at 50 mm thickness, convert thickness to 0.05 m. Volume is 5 m³.\n\nAt an entered density of 2,400 kg/m³, mass is 12,000 kg or 12 metric tonnes before allowance. The same mass is about 13.2277 US short tons.\n\nA ton label without its convention can therefore lead to a different numerical order quantity."
          },
          {
            "heading": "Choose density for the modeled layer",
            "body": "Thickness and density must describe a consistent material condition. A compacted finished layer and loose material in transport are not automatically interchangeable volume references.\n\nObtain a density appropriate to the mix and condition you are estimating.\n\nThe default density is only a demonstration value. Increasing it increases mass in direct proportion while leaving geometric volume unchanged.\n\nIf the quantity looks wrong, check area and thickness units before trying to fix it by changing density."
          },
          {
            "heading": "Thickness changes can dominate the estimate",
            "body": "For a fixed area and density, doubling thickness doubles the estimated volume and mass. A 50 mm layer is 5 cm, not 50 cm.\n\nA tenfold thickness-entry mistake creates a tenfold mass error before any allowance is applied.\n\nUse measured area directly for an irregular plan when you already have a reliable area total. If dividing the site into rectangles, prevent overlaps between pieces and use a common layer assumption when adding their mass estimates."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Is a metric tonne the same as a US ton?\nNo. This tool shows both with explicit labels.\n\nDoes it apply a compaction factor?\nNo. Match your density to the intended layer condition.\n\nIs the default density guaranteed?\nNo. It is an editable example.\n\nCan I enter an area directly?\nYes. Select Measured area.\n\nDoes it calculate project cost?\nNo. It estimates volume and mass.\n\nWhy does a US short-ton result exceed the metric-tonne number?\nA US short ton is smaller than a metric tonne.\n\nDoes extra allowance convert loose asphalt to compacted asphalt?\nNo. It is a user-selected percentage, not a calibrated compaction model."
          }
        ],
        "seo_title": "Asphalt Calculator: Volume, Density & Tons | RapidCalc",
        "seo_description": "Estimate asphalt volume and mass from area, thickness and your bulk density, with metric tonnes, US short tons and CSV.",
        "description": "Estimate asphalt volume and mass from area, thickness and your bulk density, with metric tonnes, US short tons and CSV."
      }
    },
    {
      "slug": "wavelength-calculator",
      "engine": "wavelength",
      "title": "Wavelength Calculator",
      "batch": 92,
      "before": {
        "sections": [
          {
            "heading": "How to use this calculator",
            "body": "Choose whether to find wavelength, frequency or wave speed. Enter the two known quantities and select each unit independently. Results normalize to meters, hertz and meters per second, with period shown in seconds. The wave-speed field initially contains the speed of light in vacuum. Replace that value when calculating sound or a wave in another medium. The tool does not identify your medium from a frequency or wavelength alone. Only fields used by the selected calculation are active."
          },
          {
            "heading": "Formula and method",
            "body": "For a periodic wave, speed v = frequency f × wavelength λ. Rearranging gives wavelength λ = v/f and frequency f = v/λ. The period, or time for one cycle, is T = 1/f. Hertz means cycles per second. Kilohertz, megahertz and gigahertz are 10³, 10⁶ and 10⁹ hertz. Wavelength units include meters, centimeters, millimeters, micrometers and nanometers. The relationship requires quantities describing the same wave under the same conditions."
          },
          {
            "heading": "Worked example",
            "body": "At a frequency of 100 MHz and vacuum wave speed 299,792,458 m/s, wavelength is 299,792,458 / 100,000,000 = 2.99792458 meters. The period is 1e-8 seconds. For a separate arithmetic example, a wave traveling at an entered speed of 340 m/s with frequency 170 Hz has wavelength 2 meters. The entered 340 m/s is not a prediction of sound speed at an unspecified temperature or humidity."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "All inputs must be positive; zero wavelength or frequency cannot be used in the division modes. Values are floating-point numbers, and displayed results use up to 12 significant digits. The model does not infer local sound speed, temperature, refractive index, dispersion, group velocity or medium changes. For electromagnetic waves in materials, use an appropriate propagation speed rather than assuming vacuum light speed. Supported numeric ranges are computational boundaries and do not validate a physical wave or an experimental setup."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Can I use this for sound? Yes, if you enter an appropriate sound speed.\n\nIs the default speed valid in every medium? No. It is the speed of light in vacuum.\n\nWhat does period mean? The time for one cycle, equal to 1/frequency.\n\nCan it solve for wave speed? Yes. Select Wave speed and enter frequency and wavelength.\n\nDoes it model dispersion? No. It applies the entered quantities to v = fλ."
          }
        ],
        "seo_title": "Wavelength Calculator – Formulas & Examples | RapidCalc",
        "seo_description": "Calculate wavelength, frequency or wave speed using v = fλ, with explicit units, period, worked examples and CSV.",
        "description": "Calculate wavelength, frequency or wave speed using v = fλ, with explicit units, period, worked examples and CSV."
      },
      "after": {
        "sections": [
          {
            "heading": "Choose wavelength, frequency or speed",
            "body": "Choose whether to find wavelength, frequency or wave speed. Enter the two known quantities and select each unit independently.\n\nResults normalize to meters, hertz and meters per second, with period shown in seconds. The wave-speed field initially contains the speed of light in vacuum.\n\nReplace that value when calculating sound or a wave in another medium. The tool does not identify your medium from a frequency or wavelength alone.\n\nOnly fields used by the selected calculation are active."
          },
          {
            "heading": "Periodic-wave formulas",
            "body": "v = fλ; wavelength λ = v/f; frequency f = v/λ; period T = 1/f.\n\nFor a periodic wave, speed v = frequency f × wavelength λ. Rearranging gives wavelength λ = v/f and frequency f = v/λ.\n\nThe period, or time for one cycle, is T = 1/f. Hertz means cycles per second.\n\nKilohertz, megahertz and gigahertz are 10³, 10⁶ and 10⁹ hertz. Wavelength units include meters, centimeters, millimeters, micrometers and nanometers.\n\nThe relationship requires quantities describing the same wave under the same conditions."
          },
          {
            "heading": "Example: radio and sound wavelengths",
            "body": "At a frequency of 100 MHz and vacuum wave speed 299,792,458 m/s, wavelength is 299,792,458 / 100,000,000 = 2.99792458 meters. The period is 1e-8 seconds.\n\nFor a separate arithmetic example, a wave traveling at an entered speed of 340 m/s with frequency 170 Hz has wavelength 2 meters. The entered 340 m/s is not a prediction of sound speed at an unspecified temperature or humidity."
          },
          {
            "heading": "Propagation-speed assumptions",
            "body": "All inputs must be positive; zero wavelength or frequency cannot be used in the division modes. Values are floating-point numbers, and displayed results use up to 12 significant digits.\n\nThe model does not infer local sound speed, temperature, refractive index, dispersion, group velocity or medium changes. For electromagnetic waves in materials, use an appropriate propagation speed rather than assuming vacuum light speed.\n\nSupported numeric ranges are computational boundaries and do not validate a physical wave or an experimental setup."
          },
          {
            "heading": "Example: another wave calculation",
            "body": "For a wave at 250 Hz traveling at an entered 350 m/s, wavelength is 350/250 = 1.4 m and period is 1/250 = 0.004 s. If frequency doubles at the same speed, wavelength halves to 0.7 m.\n\nThe speed is supplied here; the tool does not derive it from environmental conditions."
          },
          {
            "heading": "Frequency, wavelength and period",
            "body": "Frequency counts cycles per second. Period measures seconds per cycle, so they are reciprocals.\n\nWavelength measures distance per cycle. Multiplying cycles per second by distance per cycle gives distance per second, the propagation speed.\n\nAt fixed wave speed, a larger frequency requires a shorter wavelength. This inverse relationship depends on holding speed fixed; if the medium or wave conditions change, check whether the same speed assumption is still appropriate before comparing results."
          },
          {
            "heading": "Vacuum light speed is a specific default",
            "body": "The speed field begins with the vacuum light value. A sound-wave calculation using that unchanged default would be mathematically consistent but describe the wrong propagation speed.\n\nEnter a speed appropriate to your actual wave.\n\nLight in a material may require a different phase speed from vacuum. The calculator does not calculate refractive index or dispersion.\n\nTreat the three entered or solved quantities as one consistent periodic-wave model rather than mixing readings from different media."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Can I use this for sound?\nYes, if you enter an appropriate sound speed.\n\nIs the default speed valid in every medium?\nNo. It is the speed of light in vacuum.\n\nWhat does period mean?\nThe time for one cycle, equal to 1/frequency.\n\nCan it solve for wave speed?\nYes. Select Wave speed and enter frequency and wavelength.\n\nDoes it model dispersion?\nNo. It applies the entered quantities to v = fλ.\n\nCan I leave vacuum light speed for a sound calculation?\nNo. Enter an appropriate sound speed.\n\nIf frequency doubles, must wavelength halve?\nOnly when the wave speed is held constant."
          }
        ],
        "seo_title": "Wavelength Calculator: Frequency, Wave Speed & Period | RapidCalc",
        "seo_description": "Calculate wavelength, frequency or wave speed using v = fλ, with explicit units, period, worked examples and CSV.",
        "description": "Calculate wavelength, frequency or wave speed using v = fλ, with explicit units, period, worked examples and CSV."
      }
    },
    {
      "slug": "bond-current-yield-calculator",
      "engine": "currentyield",
      "title": "Bond Current Yield Calculator",
      "batch": 93,
      "before": {
        "sections": [
          {
            "heading": "How to use this calculator",
            "body": "Choose how to provide coupon income. Enter either face value and an annual coupon rate or annual coupon income directly. Then enter the cash market price for the same bond quantity. All money inputs must use the same currency and scale. For example, a face value for ten bonds must be paired with a market price and annual income for those same ten bonds. No exchange rate or currency conversion is applied."
          },
          {
            "heading": "Formula and method",
            "body": "Annual coupon income C = face value F × annual coupon rate r / 100 when rate mode is selected. Current yield = C / cash market price P × 100. The numerator is annual income, not one monthly or semiannual payment. If a coupon is paid twice per year, add both payments to obtain the annual amount. A price quoted as a percentage of par must first be converted to a cash price at the same scale as the coupon income."
          },
          {
            "heading": "Worked example",
            "body": "A face value of 1,000 currency units with an annual coupon rate of 8% gives annual coupon income of 80 units. At a cash market price of 950 units, current yield is 80/950 × 100, approximately 8.42105263158%. If market price is 1,000 units, current yield is 8%. If price rises to 1,100 units while annual coupon remains 80, current yield falls to approximately 7.27272727273%. These are editable arithmetic examples, not current bond quotations or investment recommendations."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "Current yield is an income-to-price ratio. It does not include gain or loss when the bond is redeemed, coupon reinvestment, time to maturity, call terms, fees, taxes or default risk. No accrued-interest adjustment is inferred. It is different from coupon rate, yield to maturity, yield to call and total return. Price must be positive; zero annual coupon gives zero current yield, which does not establish a zero-coupon bond’s maturity return. Floating-point computation is used; money is not rounded as a transaction ledger."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Is this yield to maturity? No. It calculates annual coupon income divided by current price.\n\nShould I enter one semiannual payment? No. Enter the total annual coupon income.\n\nCan I use a price quote of 95? Convert a 95%-of-par quote to the matching cash amount first.\n\nCan current yield differ from coupon rate? Yes. The denominator is market price rather than face value.\n\nIs the result guaranteed income or total return? No. It excludes risks and other return components."
          }
        ],
        "seo_title": "Bond Current Yield Calculator – Formulas & Examples | RapidCalc",
        "seo_description": "Calculate bond current yield from annual coupon income and cash market price, or derive annual coupon from face value and coupon rate.",
        "description": "Calculate bond current yield from annual coupon income and cash market price, or derive annual coupon from face value and coupon rate."
      },
      "after": {
        "sections": [
          {
            "heading": "Enter a bond coupon and cash price",
            "body": "Choose how to provide coupon income. Enter either face value and an annual coupon rate or annual coupon income directly.\n\nThen enter the cash market price for the same bond quantity. All money inputs must use the same currency and scale.\n\nFor example, a face value for ten bonds must be paired with a market price and annual income for those same ten bonds. No exchange rate or currency conversion is applied."
          },
          {
            "heading": "Current-yield formula",
            "body": "Current yield (%) = total annual coupon income / matching cash market price × 100.\n\nAnnual coupon income C = face value F × annual coupon rate r / 100 when rate mode is selected. Current yield = C / cash market price P × 100.\n\nThe numerator is annual income, not one monthly or semiannual payment. If a coupon is paid twice per year, add both payments to obtain the annual amount.\n\nA price quoted as a percentage of par must first be converted to a cash price at the same scale as the coupon income."
          },
          {
            "heading": "Example: coupon rate and market price",
            "body": "A face value of 1,000 currency units with an annual coupon rate of 8% gives annual coupon income of 80 units. At a cash market price of 950 units, current yield is 80/950 × 100, approximately 8.42105263158%.\n\nIf market price is 1,000 units, current yield is 8%. If price rises to 1,100 units while annual coupon remains 80, current yield falls to approximately 7.27272727273%.\n\nThese are editable arithmetic examples, not current bond quotations or investment recommendations."
          },
          {
            "heading": "Income ratio versus total bond return",
            "body": "Current yield is an income-to-price ratio. It does not include gain or loss when the bond is redeemed, coupon reinvestment, time to maturity, call terms, fees, taxes or default risk.\n\nNo accrued-interest adjustment is inferred. It is different from coupon rate, yield to maturity, yield to call and total return.\n\nPrice must be positive; zero annual coupon gives zero current yield, which does not establish a zero-coupon bond’s maturity return. Floating-point computation is used; money is not rounded as a transaction ledger."
          },
          {
            "heading": "Example: another income-to-price comparison",
            "body": "A bond paying 60 currency units annually at a cash price of 1,200 has current yield 5%. At price 900, the same annual coupon gives about 6.6667%.\n\nThe coupon payment did not change; the income-to-price ratio did. A higher ratio alone says nothing about whether the price difference compensates for the bond’s risks."
          },
          {
            "heading": "Coupon rate and current yield use different bases",
            "body": "A coupon rate applies to face value. Current yield applies annual coupon income to current cash price.\n\nThey coincide when that price equals the matching face value, assuming the coupon amount follows the stated rate.\n\nFor multiple bonds, use matching totals. Five bonds with total annual income 300 and total price 6,000 give the same ratio as one with income 60 and price 1,200.\n\nMixing a single-bond coupon with the group’s price would distort the result."
          },
          {
            "heading": "Price quotes and annual coupon totals",
            "body": "A quote of 98 may mean 98% of par rather than 98 currency units. For a face value of 1,000, that convention corresponds to a cash amount of 980 before any separately relevant adjustments.\n\nEstablish the quote’s meaning before entering it.\n\nIf payments are semiannual, combine both coupon payments for the numerator. This calculator does not discount payment dates or include the redemption amount, so it should not be substituted for a yield-to-maturity calculation."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Is this yield to maturity?\nNo. It calculates annual coupon income divided by current price.\n\nShould I enter one semiannual payment?\nNo. Enter the total annual coupon income.\n\nCan I use a price quote of 95?\nConvert a 95%-of-par quote to the matching cash amount first.\n\nCan current yield differ from coupon rate?\nYes. The denominator is market price rather than face value.\n\nIs the result guaranteed income or total return?\nNo. It excludes risks and other return components.\n\nIf price falls, has the coupon necessarily increased?\nNo. Current yield can rise because the denominator fell.\n\nShould I combine all annual coupon payments?\nYes. The numerator is annual income for the same bond quantity as the cash price."
          }
        ],
        "seo_title": "Bond Current Yield Calculator: Annual Coupon & Price | RapidCalc",
        "seo_description": "Calculate bond current yield from annual coupon income and cash market price, or derive annual coupon from face value and coupon rate.",
        "description": "Calculate bond current yield from annual coupon income and cash market price, or derive annual coupon from face value and coupon rate."
      }
    },
    {
      "slug": "lap-time-calculator",
      "engine": "laptime",
      "title": "Lap Time Calculator",
      "batch": 93,
      "before": {
        "sections": [
          {
            "heading": "How to use this calculator",
            "body": "Select average lap time or total duration. For average mode, enter whole completed laps and the elapsed hours, minutes and seconds for those same laps. For total mode, enter whole laps and an assumed average time in seconds per lap. A minute-and-second lap must be converted to seconds for that field: one minute thirty seconds is 90 seconds. Results show both clock format and numeric seconds."
          },
          {
            "heading": "Formula and method",
            "body": "Average lap time = total elapsed time / number of laps. Projected total time = average seconds per lap × number of laps. The lap count must be a positive whole number. Clock format uses hours:minutes:seconds and rounds to the nearest millisecond; the numeric seconds row retains the calculation before that display rounding. For a varying set of actual lap times, the quotient is the arithmetic average across the entered laps, not the fastest or median lap."
          },
          {
            "heading": "Worked example",
            "body": "Ten laps completed in 15 minutes have a total duration of 900 seconds. The average is 900/10 = 90 seconds per lap, shown as 0:01:30.000. Conversely, ten laps at an assumed average of 90 seconds project a total of 15 minutes. Three laps in 100 seconds average 33.3333333333 seconds per lap; the clock displays 0:00:33.333. Multiplying rounded clock values may differ slightly from the original total."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "The model does not require or infer a lap length. It can be used for repeated timed laps when the count and duration refer to the same activity interval. Zero elapsed time or zero assumed average is accepted as a mathematical zero, not as a plausible physical performance. Rest stops are included if the entered duration includes them. Partial laps, lap variation, distance, speed, race predictions, timing-device uncertainty and training targets are outside the model. Total supported duration is at most 1e12 seconds."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Does it assume a 400-meter lap? No. No distance is assumed.\n\nCan I enter partial laps? No. Lap count must be a positive whole number.\n\nDoes average mean fastest lap? No. It is total elapsed time divided by lap count.\n\nDoes it remove stops automatically? No. Use the elapsed interval appropriate to your calculation.\n\nWhy do clock values differ slightly from CSV? Clocks round to milliseconds; CSV retains calculated seconds."
          }
        ],
        "seo_title": "Lap Time Calculator – Formulas & Examples | RapidCalc",
        "seo_description": "Calculate average lap time from total duration and whole laps, or project total duration from an average lap time, with CSV.",
        "description": "Calculate average lap time from total duration and whole laps, or project total duration from an average lap time, with CSV."
      },
      "after": {
        "sections": [
          {
            "heading": "Enter laps and a matching duration",
            "body": "Select average lap time or total duration. For average mode, enter whole completed laps and the elapsed hours, minutes and seconds for those same laps.\n\nFor total mode, enter whole laps and an assumed average time in seconds per lap. A minute-and-second lap must be converted to seconds for that field: one minute thirty seconds is 90 seconds.\n\nResults show both clock format and numeric seconds."
          },
          {
            "heading": "Lap-average and total-time formulas",
            "body": "Average seconds per lap = total elapsed seconds / whole laps.\n\nAverage lap time = total elapsed time / number of laps. Projected total time = average seconds per lap × number of laps.\n\nThe lap count must be a positive whole number. Clock format uses hours:minutes:seconds and rounds to the nearest millisecond; the numeric seconds row retains the calculation before that display rounding.\n\nFor a varying set of actual lap times, the quotient is the arithmetic average across the entered laps, not the fastest or median lap."
          },
          {
            "heading": "Example: whole laps and fractional seconds",
            "body": "Ten laps completed in 15 minutes have a total duration of 900 seconds. The average is 900/10 = 90 seconds per lap, shown as 0:01:30.000.\n\nConversely, ten laps at an assumed average of 90 seconds project a total of 15 minutes. Three laps in 100 seconds average 33.3333333333 seconds per lap; the clock displays 0:00:33.333.\n\nMultiplying rounded clock values may differ slightly from the original total."
          },
          {
            "heading": "Average-lap interpretation and timing precision",
            "body": "The model does not require or infer a lap length. It can be used for repeated timed laps when the count and duration refer to the same activity interval.\n\nZero elapsed time or zero assumed average is accepted as a mathematical zero, not as a plausible physical performance. Rest stops are included if the entered duration includes them.\n\nPartial laps, lap variation, distance, speed, race predictions, timing-device uncertainty and training targets are outside the model. Total supported duration is at most 1e12 seconds."
          },
          {
            "heading": "Example: another lap-count calculation",
            "body": "Four laps taking 6 minutes 20 seconds total 380 seconds. Average lap time is 380/4 = 95 seconds, or 1 minute 35 seconds.\n\nAt that same assumed average, eight laps project 760 seconds, or 12 minutes 40 seconds. This projection repeats the average rather than predicting fatigue or lap-to-lap variation."
          },
          {
            "heading": "Average lap and individual lap splits",
            "body": "Different sets of individual splits can have the same total and average. Laps of 90 and 110 seconds average 100 seconds, just as two 100-second laps do.\n\nThe average alone cannot show whether pacing was steady.\n\nUse actual split records when the pattern matters. This calculator only needs total duration and lap count, so it cannot identify the fastest lap, median split or spread of lap times without additional information."
          },
          {
            "heading": "Choose elapsed time consistently",
            "body": "If your total includes pauses between laps, the average includes their time too. That may be useful for an overall session average, while a moving-lap average would require a duration that excludes those pauses consistently.\n\nDo not divide the duration of five laps by a count of four. A counting mismatch changes the answer even when every clock entry is accurate.\n\nFor multiple sessions with unequal lap counts, combine total seconds and total laps before taking a combined average."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Does it assume a 400-meter lap?\nNo. No distance is assumed.\n\nCan I enter partial laps?\nNo. Lap count must be a positive whole number.\n\nDoes average mean fastest lap?\nNo. It is total elapsed time divided by lap count.\n\nDoes it remove stops automatically?\nNo. Use the elapsed interval appropriate to your calculation.\n\nWhy do clock values differ slightly from CSV?\nClocks round to milliseconds; CSV retains calculated seconds.\n\nCan different lap patterns have the same average?\nYes. The average does not show split variation.\n\nHow should I combine sessions with different lap counts?\nDivide their combined elapsed time by their combined lap count."
          }
        ],
        "seo_title": "Lap Time Calculator: Average Lap & Total Duration | RapidCalc",
        "seo_description": "Calculate average lap time from total duration and whole laps, or project total duration from an average lap time, with CSV.",
        "description": "Calculate average lap time from total duration and whole laps, or project total duration from an average lap time, with CSV."
      }
    },
    {
      "slug": "z-score-calculator",
      "engine": "zscore",
      "title": "Z-Score Calculator",
      "batch": 93,
      "before": {
        "sections": [
          {
            "heading": "How to use this calculator",
            "body": "Choose whether to calculate a z-score or a raw value. Enter the mean and a positive standard deviation for the data you want to describe. In z-score mode, enter the observed raw value. In reverse mode, enter a signed z-score. Value, mean and standard deviation must use the same original units. The z-score itself is unitless. The tool accepts the statistics you supply rather than estimating them from a list of observations."
          },
          {
            "heading": "Formula and method",
            "body": "The standardized score is z = (x − mean)/standard deviation. Rearranging gives x = mean + z × standard deviation. Subtracting the mean centers the value, and division expresses its distance in standard-deviation units. A positive z-score is above the supplied mean, a negative z-score is below it and zero is at it. A standard deviation of zero cannot be a divisor and is rejected."
          },
          {
            "heading": "Worked example",
            "body": "For raw value 85, mean 70 and standard deviation 10, z = (85 − 70)/10 = 1.5. The value lies 1.5 supplied standard deviations above the mean. A z-score of -2 with the same mean and standard deviation corresponds to 70 + (-2 × 10) = 50. These examples describe relative position only; they do not assign a percentile, grade, health interpretation or probability."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "Standardization alone does not make an arbitrary data distribution normal. Percentiles and tail probabilities require a distribution model, so they are not produced here. Nor does a large absolute z-score by itself establish an outlier or an error. Choose population or sample statistics consistently for your purpose. This calculator does not choose an estimator, validate the data collection method or calculate a modified z-score based on median and median absolute deviation. Inputs and computed outputs have explicit finite computational limits; floating-point precision applies."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Is the z-score a percentage? No. It is a unitless distance in standard deviations.\n\nDoes a negative score mean an invalid value? No. It means below the supplied mean.\n\nCan standard deviation be zero? No. Division by zero is undefined.\n\nDoes this assume a normal distribution? No distribution is inferred, and no normal probability is returned.\n\nDoes it identify outliers automatically? No. Interpretation requires context beyond this arithmetic."
          }
        ],
        "seo_title": "Z-Score Calculator – Formulas & Examples | RapidCalc",
        "seo_description": "Calculate a z-score from a raw value, mean and standard deviation, or solve for a raw value from a z-score, with formulas and CSV.",
        "description": "Calculate a z-score from a raw value, mean and standard deviation, or solve for a raw value from a z-score, with formulas and CSV."
      },
      "after": {
        "sections": [
          {
            "heading": "Standardize a value or reverse a z-score",
            "body": "Choose whether to calculate a z-score or a raw value. Enter the mean and a positive standard deviation for the data you want to describe.\n\nIn z-score mode, enter the observed raw value. In reverse mode, enter a signed z-score.\n\nValue, mean and standard deviation must use the same original units. The z-score itself is unitless.\n\nThe tool accepts the statistics you supply rather than estimating them from a list of observations."
          },
          {
            "heading": "Z-score and raw-value formulas",
            "body": "z = (x − mean)/standard deviation; x = mean + z × standard deviation.\n\nThe standardized score is z = (x − mean)/standard deviation. Rearranging gives x = mean + z × standard deviation.\n\nSubtracting the mean centers the value, and division expresses its distance in standard-deviation units. A positive z-score is above the supplied mean, a negative z-score is below it and zero is at it.\n\nA standard deviation of zero cannot be a divisor and is rejected."
          },
          {
            "heading": "Example: above and below the mean",
            "body": "For raw value 85, mean 70 and standard deviation 10, z = (85 − 70)/10 = 1.5. The value lies 1.5 supplied standard deviations above the mean.\n\nA z-score of -2 with the same mean and standard deviation corresponds to 70 + (-2 × 10) = 50. These examples describe relative position only; they do not assign a percentile, grade, health interpretation or probability."
          },
          {
            "heading": "What standardization can establish",
            "body": "Standardization alone does not make an arbitrary data distribution normal. Percentiles and tail probabilities require a distribution model, so they are not produced here.\n\nNor does a large absolute z-score by itself establish an outlier or an error. Choose population or sample statistics consistently for your purpose.\n\nThis calculator does not choose an estimator, validate the data collection method or calculate a modified z-score based on median and median absolute deviation. Inputs and computed outputs have explicit finite computational limits; floating-point precision applies."
          },
          {
            "heading": "Example: another standardized-value calculation",
            "body": "With mean 100 and standard deviation 15, a value of 130 gives z = 2. A value of 85 gives z = -1.\n\nIn reverse mode, z = 0.5 gives 107.5. These results express relative distances from the supplied mean; they do not provide percentile ranks without an additional distribution assumption."
          },
          {
            "heading": "Compare relative distance rather than raw units",
            "body": "A difference of ten units can be large or small relative to the spread of a dataset. Dividing by its standard deviation puts that difference on a shared scale.\n\nA z-score of 2 describes two supplied standard deviations above the mean regardless of the raw unit.\n\nThat does not make unrelated datasets directly comparable in every respect. Check how the mean and spread were obtained, which population they describe and whether the observation belongs to that reference group."
          },
          {
            "heading": "Why a z-score is not automatically a percentile",
            "body": "An arithmetic standardization can be applied even when the original distribution is skewed or irregular. To translate a score into a percentile, you would need an appropriate distribution model or an empirical ranking.\n\nThis calculator supplies neither.\n\nA large score can prompt closer examination, but it does not by itself prove an outlier, a data-entry error or an unusual clinical condition. Context, sample size and the reference statistics matter when interpreting the standardized distance."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Is the z-score a percentage?\nNo. It is a unitless distance in standard deviations.\n\nDoes a negative score mean an invalid value?\nNo. It means below the supplied mean.\n\nCan standard deviation be zero?\nNo. Division by zero is undefined.\n\nDoes this assume a normal distribution?\nNo distribution is inferred, and no normal probability is returned.\n\nDoes it identify outliers automatically?\nNo. Interpretation requires context beyond this arithmetic.\n\nDoes z = 2 automatically mean a fixed percentile?\nNo. A percentile needs a distribution model or empirical data.\n\nWill changing raw measurement units change z?\nA consistent positive rescaling of value, mean and SD leaves z unchanged."
          }
        ],
        "seo_title": "Z-Score Calculator: Standardize Values & Reverse a Score | RapidCalc",
        "seo_description": "Calculate a z-score from a raw value, mean and standard deviation, or solve for a raw value from a z-score, with formulas and CSV.",
        "description": "Calculate a z-score from a raw value, mean and standard deviation, or solve for a raw value from a z-score, with formulas and CSV."
      }
    },
    {
      "slug": "brick-calculator",
      "engine": "brick",
      "title": "Brick Calculator",
      "batch": 93,
      "before": {
        "sections": [
          {
            "heading": "How to use this calculator",
            "body": "Enter the wall face length and height and select meters or feet. Enter total opening area in the corresponding square unit, using the same wall face and avoiding overlapping deductions. Then enter brick face length and height, their unit and nominal joint width. Face dimensions describe the visible length and height, not brick depth. Choose the number of equivalent parallel face layers and any extra allowance. The main result is a rounded-up whole-brick estimate."
          },
          {
            "heading": "Formula and method",
            "body": "Gross face area = wall length × wall height. Net face area = gross face area − openings. Nominal module area = (brick face length + joint width) × (brick face height + joint width). Unrounded base count = net area / module area × parallel face layers. Adjusted count = base count × (1 + allowance/100), then round upward to whole bricks. The same nominal joint spacing is used horizontally and vertically. Units are converted before calculating."
          },
          {
            "heading": "Worked example",
            "body": "A 5 m by 3 m wall face has 15 m² of gross area. With no openings, brick face dimensions 215 mm by 65 mm and 10 mm joints, the nominal module is 0.225 × 0.075 = 0.016875 m². One parallel face layer gives approximately 888.8889 bricks before allowance. Applying a 10% allowance gives approximately 977.7778, rounded up to 978 bricks. These dimensions and allowance are editable arithmetic examples."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "This is an area/module approximation, not a bond layout or construction specification. Boundary joints, cut bricks, bond pattern, corners, returns, piers, ties, breakage and packaging can change actual quantities. Layers simply multiply equivalent face coverage; they do not determine structural wall thickness. Joint volume and mortar volume are not computed. Openings cannot exceed gross face area. Positive brick dimensions are required; zero net area gives zero bricks. The whole estimate is limited to one billion bricks."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Does it calculate wall thickness? No. Layers multiply face coverage without designing a wall section.\n\nAre openings entered in square meters or square feet? Use the square unit corresponding to the selected wall dimensions.\n\nDoes it estimate mortar volume? No. Joint spacing only sets the nominal face module.\n\nAre the default brick dimensions universal? No. Enter the actual dimensions for your material.\n\nDoes it optimize cuts or bond pattern? No. It is an area-based quantity estimate."
          }
        ],
        "seo_title": "Brick Calculator – Formulas & Examples | RapidCalc",
        "seo_description": "Estimate whole bricks from wall face area, openings, brick face dimensions, joint spacing and an editable allowance. Includes metric/US units and CSV.",
        "description": "Estimate whole bricks from wall face area, openings, brick face dimensions, joint spacing and an editable allowance. Includes metric/US units and CSV."
      },
      "after": {
        "sections": [
          {
            "heading": "Measure a brick-covered wall face",
            "body": "Enter the wall face length and height and select meters or feet. Enter total opening area in the corresponding square unit, using the same wall face and avoiding overlapping deductions.\n\nThen enter brick face length and height, their unit and nominal joint width. Face dimensions describe the visible length and height, not brick depth.\n\nChoose the number of equivalent parallel face layers and any extra allowance. The main result is a rounded-up whole-brick estimate."
          },
          {
            "heading": "Brick module and quantity formula",
            "body": "Bricks = ceiling[net face area / nominal face module × layers × (1 + allowance/100)].\n\nGross face area = wall length × wall height. Net face area = gross face area − openings.\n\nNominal module area = (brick face length + joint width) × (brick face height + joint width). Unrounded base count = net area / module area × parallel face layers.\n\nAdjusted count = base count × (1 + allowance/100), then round upward to whole bricks. The same nominal joint spacing is used horizontally and vertically.\n\nUnits are converted before calculating."
          },
          {
            "heading": "Example: openings, joints and whole bricks",
            "body": "A 5 m by 3 m wall face has 15 m² of gross area. With no openings, brick face dimensions 215 mm by 65 mm and 10 mm joints, the nominal module is 0.225 × 0.075 = 0.016875 m².\n\nOne parallel face layer gives approximately 888.8889 bricks before allowance. Applying a 10% allowance gives approximately 977.7778, rounded up to 978 bricks.\n\nThese dimensions and allowance are editable arithmetic examples."
          },
          {
            "heading": "Face coverage versus a masonry layout",
            "body": "This is an area/module approximation, not a bond layout or construction specification. Boundary joints, cut bricks, bond pattern, corners, returns, piers, ties, breakage and packaging can change actual quantities.\n\nLayers simply multiply equivalent face coverage; they do not determine structural wall thickness. Joint volume and mortar volume are not computed.\n\nOpenings cannot exceed gross face area. Positive brick dimensions are required; zero net area gives zero bricks.\n\nThe whole estimate is limited to one billion bricks."
          },
          {
            "heading": "Example: another nominal-module estimate",
            "body": "For 10 m² of net coverage with a 0.20 m by 0.10 m nominal module, one layer needs 10/0.02 = 500 modules before allowance. A 5% allowance raises the estimate to 525 whole bricks.\n\nThe module includes the joint allowance; it is not the same as measuring only the visible brick face."
          },
          {
            "heading": "Brick face size versus nominal module",
            "body": "The brick’s face length and height are increased by the entered joint width to form a repeating module. This accounts for spacing in an area estimate without placing each individual brick.\n\nEntering nominal dimensions that already include joints and then adding joints again would reduce the count incorrectly.\n\nCheck the dimension convention supplied with your material. Brick depth is a different dimension from face height and is not an input to this face-coverage model."
          },
          {
            "heading": "Openings and parallel face layers",
            "body": "Door and window deductions must be areas. A rectangular opening 1 m wide and 2 m high contributes 2 m², not 3 meters.\n\nUse the square unit corresponding to the selected wall dimensions.\n\nThe layer setting repeats equivalent face coverage. It does not decide how bricks interlock across a wall section.\n\nA real bond, corners or returns can require a different arrangement from simply repeating an area estimate, so keep this count separate from a detailed masonry layout."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Does it calculate wall thickness?\nNo. Layers multiply face coverage without designing a wall section.\n\nAre openings entered in square meters or square feet?\nUse the square unit corresponding to the selected wall dimensions.\n\nDoes it estimate mortar volume?\nNo. Joint spacing only sets the nominal face module.\n\nAre the default brick dimensions universal?\nNo. Enter the actual dimensions for your material.\n\nDoes it optimize cuts or bond pattern?\nNo. It is an area-based quantity estimate.\n\nWhat if my brick size already includes a joint allowance?\nDo not add that same allowance twice.\n\nDoes a face-layer count specify a structural wall thickness?\nNo. It repeats face coverage only."
          }
        ],
        "seo_title": "Brick Calculator: Wall Area, Openings & Joint Spacing | RapidCalc",
        "seo_description": "Estimate whole bricks from wall face area, openings, brick face dimensions, joint spacing and an editable allowance. Includes metric/US units and CSV.",
        "description": "Estimate whole bricks from wall face area, openings, brick face dimensions, joint spacing and an editable allowance. Includes metric/US units and CSV."
      }
    },
    {
      "slug": "angle-converter",
      "engine": "angleconvert",
      "title": "Angle Converter",
      "batch": 93,
      "before": {
        "sections": [
          {
            "heading": "How to use this calculator",
            "body": "Enter a signed angle and choose source and destination units. The main result shows the destination value, while the table lists all seven equivalents. Swap exchanges unit choices while retaining the input number. Decimal values are accepted; enter an angle such as 30.5 degrees rather than a combined degrees-minutes-seconds text expression. Negative angles and values greater than one full turn remain signed and unwrapped."
          },
          {
            "heading": "Formula and method",
            "body": "A full turn is 360 degrees, 2π radians or 400 gradians. One degree is 60 arcminutes and 3,600 arcseconds. One milliradian is exactly 0.001 radians. Convert the input to radians using the source factor, then divide by the destination factor. The use of π means decimal results for radian-degree conversions are generally approximations. The mathematical radian is dimensionless but is labeled explicitly to distinguish it from other angle conventions."
          },
          {
            "heading": "Worked example",
            "body": "180 degrees converts to π radians, displayed approximately as 3.14159265359 radians. Ninety degrees is 100 gon or one quarter turn. One degree equals 60 arcminutes and 3,600 arcseconds. A negative half turn gives -180 degrees, and two turns gives 720 degrees. The converter retains these values rather than reducing them to a bearing between zero and 360 degrees."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "Supported nonzero input magnitudes are 1e-15 through 1e12 in the selected unit, plus zero. Computation uses floating-point numbers, and displayed values use up to 12 significant digits. Very large angles may lose fine angular detail. This does not calculate trigonometric functions, triangle geometry or compass headings. Military mil systems are not included: a milliradian is not silently replaced by a 6,400-per-turn convention. Arcminutes and arcseconds here measure angles, not elapsed time."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Are arcminutes units of time? No. Here they are one sixtieth of an angular degree.\n\nDoes it wrap 720 degrees to zero? No. Multi-turn values are retained.\n\nCan I enter a negative angle? Yes. Its sign is preserved.\n\nIs a milliradian a military mil? This tool uses exactly 0.001 rad, not a military turn division.\n\nCan I enter degrees, minutes and seconds together? Convert them to a decimal angle first."
          }
        ],
        "seo_title": "Angle Converter – Formulas & Examples | RapidCalc",
        "seo_description": "Convert degrees, radians, gradians, turns, arcminutes, arcseconds and milliradians while retaining signed and multi-turn values.",
        "description": "Convert degrees, radians, gradians, turns, arcminutes, arcseconds and milliradians while retaining signed and multi-turn values."
      },
      "after": {
        "sections": [
          {
            "heading": "Select an angular unit",
            "body": "Enter a signed angle and choose source and destination units. The main result shows the destination value, while the table lists all seven equivalents.\n\nSwap exchanges unit choices while retaining the input number. Decimal values are accepted; enter an angle such as 30.5 degrees rather than a combined degrees-minutes-seconds text expression.\n\nNegative angles and values greater than one full turn remain signed and unwrapped."
          },
          {
            "heading": "Angle conversion relationships",
            "body": "One turn = 360° = 2π rad = 400 gon; 1° = 60 arcmin = 3,600 arcsec.\n\nA full turn is 360 degrees, 2π radians or 400 gradians. One degree is 60 arcminutes and 3,600 arcseconds.\n\nOne milliradian is exactly 0.001 radians. Convert the input to radians using the source factor, then divide by the destination factor.\n\nThe use of π means decimal results for radian-degree conversions are generally approximations. The mathematical radian is dimensionless but is labeled explicitly to distinguish it from other angle conventions."
          },
          {
            "heading": "Example: signed angles and full turns",
            "body": "180 degrees converts to π radians, displayed approximately as 3.14159265359 radians. Ninety degrees is 100 gon or one quarter turn.\n\nOne degree equals 60 arcminutes and 3,600 arcseconds. A negative half turn gives -180 degrees, and two turns gives 720 degrees.\n\nThe converter retains these values rather than reducing them to a bearing between zero and 360 degrees."
          },
          {
            "heading": "Angle conventions and numeric precision",
            "body": "Supported nonzero input magnitudes are 1e-15 through 1e12 in the selected unit, plus zero. Computation uses floating-point numbers, and displayed values use up to 12 significant digits.\n\nVery large angles may lose fine angular detail. This does not calculate trigonometric functions, triangle geometry or compass headings.\n\nMilitary mil systems are not included: a milliradian is not silently replaced by a 6,400-per-turn convention. Arcminutes and arcseconds here measure angles, not elapsed time."
          },
          {
            "heading": "Example: another decimal-angle conversion",
            "body": "An angle of 30.5 degrees equals 30 degrees 30 arcminutes, or 1,830 arcminutes total. In radians it is 30.5 × π/180, approximately 0.532325421858.\n\nEntering 30.30 decimal degrees would mean 30 degrees 18 arcminutes instead, so decimal degrees and a written degrees-minutes notation should not be confused."
          },
          {
            "heading": "Decimal degrees and degrees-minutes-seconds",
            "body": "Convert a positive DMS magnitude to decimal degrees as degrees + minutes/60 + seconds/3600. Apply the intended sign to the resulting whole angle.\n\nThis tool expects a decimal numeric amount in one selected unit rather than parsing a DMS string.\n\nFor example, 12 degrees 15 minutes is 12.25 degrees. The decimal fraction is one quarter of a degree, not fifteen hundredths.\n\nArcminutes and arcseconds are angular subdivisions even though their names resemble time units."
          },
          {
            "heading": "Unwrapped rotations and compass bearings",
            "body": "Angles differing by full turns can point in the same final direction while representing different accumulated rotation. The converter retains the accumulated value, so 450 degrees becomes 1.25 turns instead of being replaced by 90 degrees.\n\nA compass-bearing normalization is a separate operation. Keeping the unwrapped value is useful when repeated rotation matters, but it should not be mistaken for a bearing convention or a military mil system."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Are arcminutes units of time?\nNo. Here they are one sixtieth of an angular degree.\n\nDoes it wrap 720 degrees to zero?\nNo. Multi-turn values are retained.\n\nCan I enter a negative angle?\nYes. Its sign is preserved.\n\nIs a milliradian a military mil?\nThis tool uses exactly 0.001 rad, not a military turn division.\n\nCan I enter degrees, minutes and seconds together?\nConvert them to a decimal angle first.\n\nWhat is 12°15′ in decimal degrees?\n12.25 degrees.\n\nWill 450 degrees be reduced to 90?\nNo. Full rotations are retained."
          }
        ],
        "seo_title": "Angle Converter: Degrees, Radians, Turns & Arcseconds | RapidCalc",
        "seo_description": "Convert degrees, radians, gradians, turns, arcminutes, arcseconds and milliradians while retaining signed and multi-turn values.",
        "description": "Convert degrees, radians, gradians, turns, arcminutes, arcseconds and milliradians while retaining signed and multi-turn values."
      }
    },
    {
      "slug": "operating-margin-calculator",
      "engine": "operatingmargin",
      "title": "Operating Margin Calculator",
      "batch": 94,
      "before": {
        "sections": [
          {
            "heading": "How to use this calculator",
            "body": "Enter net revenue and operating income for the same accounting period and reporting scope. Use a negative operating-income value for a loss. Both money amounts must use the same currency and scale: for example, do not pair revenue in millions with operating income in single currency units. The result is operating margin as a percentage. Additional rows retain the inputs and show operating income per 100 units of revenue. No currency conversion or reporting-period conversion is applied."
          },
          {
            "heading": "Formula and method",
            "body": "Operating margin = operating income / net revenue × 100. The denominator must be positive. An operating loss produces a negative margin, and zero operating income produces zero margin. Multiplying both inputs by the same positive scale factor leaves the ratio unchanged. Operating income is accepted as an already classified figure from your records; the calculator does not reconstruct it from cost of sales, salaries, depreciation, interest or taxes."
          },
          {
            "heading": "Worked example",
            "body": "Net revenue of 75,000 currency units and operating income of 15,000 gives 15,000/75,000 × 100 = 20%. This means the supplied figures show 20 units of operating income per 100 units of net revenue. If operating income is instead -7,500 with revenue unchanged, operating margin is -10%. These are arithmetic examples, not industry benchmarks or projections of future performance."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "Operating margin differs from gross margin, net margin and markup. It is not cash flow, return on invested capital or an investment return. Differences in accounting policies, reporting scope and adjustments can affect comparisons. The tool does not validate the classification of operating income or reconcile adjusted and reported measures. Positive revenue is required; a zero-revenue ratio is undefined. Floating-point arithmetic is used without transaction-ledger currency rounding. No desirable margin threshold, industry average or business recommendation is inferred."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Can operating margin be negative? Yes, when the supplied operating income is a loss.\n\nDoes it calculate net profit margin? No. Use operating income rather than net income.\n\nDo I need a currency selector? No. Both inputs must use the same currency and scale.\n\nCan I mix annual revenue with monthly income? No. Use the same reporting period.\n\nDoes it classify which expenses are operating? No. Supply an appropriate reported operating-income figure."
          }
        ],
        "seo_title": "Operating Margin Calculator – Formulas & Examples | RapidCalc",
        "seo_description": "Calculate operating margin from reported operating income or loss and net revenue for the same period, currency and reporting scope.",
        "description": "Calculate operating margin from reported operating income or loss and net revenue for the same period, currency and reporting scope."
      },
      "after": {
        "sections": [
          {
            "heading": "Enter matching operating figures",
            "body": "Enter net revenue and operating income for the same accounting period and reporting scope. Use a negative operating-income value for a loss.\n\nBoth money amounts must use the same currency and scale: for example, do not pair revenue in millions with operating income in single currency units. The result is operating margin as a percentage.\n\nAdditional rows retain the inputs and show operating income per 100 units of revenue. No currency conversion or reporting-period conversion is applied."
          },
          {
            "heading": "Operating-margin formula",
            "body": "Operating margin (%) = operating income / net revenue × 100.\n\nOperating margin = operating income / net revenue × 100. The denominator must be positive.\n\nAn operating loss produces a negative margin, and zero operating income produces zero margin. Multiplying both inputs by the same positive scale factor leaves the ratio unchanged.\n\nOperating income is accepted as an already classified figure from your records; the calculator does not reconstruct it from cost of sales, salaries, depreciation, interest or taxes."
          },
          {
            "heading": "Example: an operating profit or loss",
            "body": "Net revenue of 75,000 currency units and operating income of 15,000 gives 15,000/75,000 × 100 = 20%. This means the supplied figures show 20 units of operating income per 100 units of net revenue.\n\nIf operating income is instead -7,500 with revenue unchanged, operating margin is -10%. These are arithmetic examples, not industry benchmarks or projections of future performance."
          },
          {
            "heading": "Comparability of reported margins",
            "body": "Operating margin differs from gross margin, net margin and markup. It is not cash flow, return on invested capital or an investment return.\n\nDifferences in accounting policies, reporting scope and adjustments can affect comparisons. The tool does not validate the classification of operating income or reconcile adjusted and reported measures.\n\nPositive revenue is required; a zero-revenue ratio is undefined. Floating-point arithmetic is used without transaction-ledger currency rounding.\n\nNo desirable margin threshold, industry average or business recommendation is inferred."
          },
          {
            "heading": "Example: another period comparison",
            "body": "Quarterly net revenue of 200,000 and operating income of 30,000 gives a 15% operating margin. If revenue rises to 250,000 and income to 32,500, income increased but margin falls to 13%.\n\nThe percentage describes income relative to revenue, so it can move differently from the currency total."
          },
          {
            "heading": "Margin percentage and income amount",
            "body": "Operating income and operating margin answer different questions. One describes the amount reported from operations, while the other scales that amount by revenue.\n\nWhen comparing periods, read both values rather than treating a higher margin as proof of a larger operating-income total.\n\nThe currency scale cancels only when applied consistently. Entering revenue in millions and operating income in thousands creates a scale mismatch even if both numbers came from the same report."
          },
          {
            "heading": "Reported and adjusted figures",
            "body": "A company may present an adjusted operating-income measure alongside the reported figure. Adjustments can change the numerator and the resulting ratio.\n\nRecord which measure you used instead of labeling both simply as the same operating margin.\n\nUse the same period and scope for revenue and income. A segment numerator paired with consolidated company revenue does not describe that segment’s own margin.\n\nThis calculator performs the ratio but does not reconcile reporting definitions or judge an appropriate industry benchmark."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Can operating margin be negative?\nYes, when the supplied operating income is a loss.\n\nDoes it calculate net profit margin?\nNo. Use operating income rather than net income.\n\nDo I need a currency selector?\nNo. Both inputs must use the same currency and scale.\n\nCan I mix annual revenue with monthly income?\nNo. Use the same reporting period.\n\nDoes it classify which expenses are operating?\nNo. Supply an appropriate reported operating-income figure.\n\nCan operating income rise while margin falls?\nYes. Revenue may rise by a larger proportion.\n\nCan I mix segment income with total-company revenue?\nThat would not represent the segment’s own operating margin."
          }
        ],
        "seo_title": "Operating Margin Calculator: Income, Revenue & Losses | RapidCalc",
        "seo_description": "Calculate operating margin from reported operating income or loss and net revenue for the same period, currency and reporting scope.",
        "description": "Calculate operating margin from reported operating income or loss and net revenue for the same period, currency and reporting scope."
      }
    },
    {
      "slug": "step-length-calculator",
      "engine": "steplength",
      "title": "Step Length Calculator",
      "batch": 94,
      "before": {
        "sections": [
          {
            "heading": "How to use this calculator",
            "body": "Choose average step length or modeled distance. For average length, enter measured distance and the total number of steps over exactly that interval. Count contacts from both feet, with each contact representing one step. For distance mode, enter an assumed average length per step and a whole step count. Unit choices are explicit. The tool reports metric and inch length equivalents and distance in meters and kilometers. It does not read a phone sensor or detect a walking interval automatically."
          },
          {
            "heading": "Formula and method",
            "body": "Average step length = measured distance / total all-foot steps. Modeled distance = supplied average step length × step count. Distance units are converted to meters before solving. One international foot is 0.3048 m, one inch is 0.0254 m and one international mile is 1,609.344 m. Step count is a positive whole number. The quotient is an interval average rather than a measurement of an individual left or right step."
          },
          {
            "heading": "Worked example",
            "body": "A measured distance of 750 meters covered in 1,000 all-foot steps gives 750/1,000 = 0.75 meters per step, or 75 centimeters. In reverse mode, 1,000 steps at a supplied average of 75 centimeters gives 750 meters. The default 75 centimeters is an editable arithmetic example, not a recommended length. If the count includes only one foot, it is not the all-foot count required by this calculator."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "Step length and stride length are different descriptions. A stride from one foot contact to the next contact of the same foot typically spans two alternating steps, whose individual lengths need not be equal. This tool does not estimate left-right differences, cadence, gait quality, calories or a suitable target. Distance and step count must cover the same route and interval. Sensor-count error, route-measurement error, terrain and changing step lengths affect the average. Zero distance or assumed length is permitted as mathematical zero and is not a physical-performance assessment."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Does this calculate stride length? No. It reports distance per all-foot step.\n\nShould I count contacts from both feet? Yes. Each foot contact is one step.\n\nIs the default length a target? No. It is an editable example.\n\nDoes it estimate calories? No. Only length, distance and step-count arithmetic are used.\n\nDoes this assess a gait problem? No. It provides no clinical interpretation."
          }
        ],
        "seo_title": "Step Length Calculator – Formulas & Examples | RapidCalc",
        "seo_description": "Calculate average step length from measured distance and all-foot steps, or model distance from a supplied average step length.",
        "description": "Calculate average step length from measured distance and all-foot steps, or model distance from a supplied average step length."
      },
      "after": {
        "sections": [
          {
            "heading": "Measure distance and all-foot steps",
            "body": "Choose average step length or modeled distance. For average length, enter measured distance and the total number of steps over exactly that interval.\n\nCount contacts from both feet, with each contact representing one step. For distance mode, enter an assumed average length per step and a whole step count.\n\nUnit choices are explicit. The tool reports metric and inch length equivalents and distance in meters and kilometers.\n\nIt does not read a phone sensor or detect a walking interval automatically."
          },
          {
            "heading": "Step-length and distance formulas",
            "body": "Average length per all-foot step = measured distance / total foot contacts.\n\nAverage step length = measured distance / total all-foot steps. Modeled distance = supplied average step length × step count.\n\nDistance units are converted to meters before solving. One international foot is 0.3048 m, one inch is 0.0254 m and one international mile is 1,609.344 m.\n\nStep count is a positive whole number. The quotient is an interval average rather than a measurement of an individual left or right step."
          },
          {
            "heading": "Example: a measured walking interval",
            "body": "A measured distance of 750 meters covered in 1,000 all-foot steps gives 750/1,000 = 0.75 meters per step, or 75 centimeters. In reverse mode, 1,000 steps at a supplied average of 75 centimeters gives 750 meters.\n\nThe default 75 centimeters is an editable arithmetic example, not a recommended length. If the count includes only one foot, it is not the all-foot count required by this calculator."
          },
          {
            "heading": "Step counts, strides and measurement scope",
            "body": "Step length and stride length are different descriptions. A stride from one foot contact to the next contact of the same foot typically spans two alternating steps, whose individual lengths need not be equal.\n\nThis tool does not estimate left-right differences, cadence, gait quality, calories or a suitable target. Distance and step count must cover the same route and interval.\n\nSensor-count error, route-measurement error, terrain and changing step lengths affect the average. Zero distance or assumed length is permitted as mathematical zero and is not a physical-performance assessment."
          },
          {
            "heading": "Example: another combined interval",
            "body": "A measured 120-meter interval with 160 total foot contacts gives 120/160 = 0.75 meters per step. A separate interval of 80 meters in 120 steps gives about 0.666667 meters per step.\n\nCombined average is 200/280, about 0.714286 meters—not the simple mean of those two interval averages, because the step counts differ."
          },
          {
            "heading": "Combine intervals using totals",
            "body": "When several intervals have different numbers of steps, add their measured distances and their all-foot counts before dividing. This gives each step its appropriate contribution to the overall average.\n\nA simple average of interval averages gives each interval equal weight even when one contains many more steps. Keep the original distance and count with the result so the combined calculation can be reproduced later."
          },
          {
            "heading": "Check what the step count represents",
            "body": "A count based on only left-foot contacts is different from a total all-foot count. Substituting it directly would roughly double distance per counted contact in an alternating sequence.\n\nUse the counting convention the calculator requests.\n\nThe quotient also reflects distance-measurement error and missed or extra contacts. Repeating an observation can reveal inconsistent inputs, but this tool does not diagnose the source of the difference or establish a recommended gait pattern."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Does this calculate stride length?\nNo. It reports distance per all-foot step.\n\nShould I count contacts from both feet?\nYes. Each foot contact is one step.\n\nIs the default length a target?\nNo. It is an editable example.\n\nDoes it estimate calories?\nNo. Only length, distance and step-count arithmetic are used.\n\nDoes this assess a gait problem?\nNo. It provides no clinical interpretation.\n\nCan I average interval averages directly?\nUse combined distance divided by combined steps when counts differ.\n\nWill a one-foot-only count work as entered?\nNo. This tool expects total contacts from both feet."
          }
        ],
        "seo_title": "Step Length Calculator: Measured Distance & All-Foot Steps | RapidCalc",
        "seo_description": "Calculate average step length from measured distance and all-foot steps, or model distance from a supplied average step length.",
        "description": "Calculate average step length from measured distance and all-foot steps, or model distance from a supplied average step length."
      }
    },
    {
      "slug": "midpoint-calculator",
      "engine": "midpoint",
      "title": "Midpoint Calculator",
      "batch": 94,
      "before": {
        "sections": [
          {
            "heading": "How to use this calculator",
            "body": "Choose two or three dimensions, then enter both endpoints in a common Cartesian coordinate frame. In two dimensions, only x and y coordinates are used. In three dimensions, z is included as well. Signed and decimal coordinates are accepted. The main result is a coordinate tuple for the midpoint. Separate rows show each midpoint coordinate and straight-line endpoint distance. Use matching spatial units if you want the distance to represent an ordinary Euclidean length."
          },
          {
            "heading": "Formula and method",
            "body": "In two dimensions, midpoint M = ((x₁ + x₂)/2, (y₁ + y₂)/2). In three dimensions, include (z₁ + z₂)/2 as the third coordinate. Each coordinate is averaged independently. Endpoint distance is the square root of the sum of squared differences between matching coordinates. Reversing the endpoint order leaves both midpoint and distance unchanged. Identical endpoints have a midpoint equal to that same point and distance zero."
          },
          {
            "heading": "Worked example",
            "body": "For endpoints (2, 4) and (8, 10), the midpoint is ((2 + 8)/2, (4 + 10)/2) = (5, 7). In three dimensions, endpoints (2, 4, 0) and (8, 10, 6) give (5, 7, 3). The midpoint divides the straight segment into equal parts. These are Cartesian examples; interpreting the same numeric pair as geographic latitude and longitude would require a different model."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "Coordinates are limited to magnitudes of one trillion and use floating-point arithmetic. Displayed results use up to 12 significant digits. No axis rotation, coordinate-system transformation, weighting or map projection is performed. A halfway coordinate is different from a distance-weighted path midpoint when a route bends. This tool does not calculate a midpoint on the Earth’s surface, a midpoint along a road or a center of mass with unequal masses. Spatial axes should share compatible units and scaling."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Can I use negative coordinates? Yes. Signs are preserved in the coordinate averages.\n\nAre identical points accepted? Yes. The midpoint is that point and distance is zero.\n\nDoes reversing the endpoints change the answer? No.\n\nCan I enter latitude and longitude? Use a geographic midpoint tool instead; this is Cartesian arithmetic.\n\nDoes it calculate a weighted midpoint? No. Both endpoints have equal weight."
          }
        ],
        "seo_title": "Midpoint Calculator – Formulas & Examples | RapidCalc",
        "seo_description": "Find the midpoint between two points in 2D or 3D Cartesian coordinates, with endpoint distance, formulas and CSV.",
        "description": "Find the midpoint between two points in 2D or 3D Cartesian coordinates, with endpoint distance, formulas and CSV."
      },
      "after": {
        "sections": [
          {
            "heading": "Choose 2D or 3D endpoints",
            "body": "Choose two or three dimensions, then enter both endpoints in a common Cartesian coordinate frame. In two dimensions, only x and y coordinates are used.\n\nIn three dimensions, z is included as well. Signed and decimal coordinates are accepted.\n\nThe main result is a coordinate tuple for the midpoint. Separate rows show each midpoint coordinate and straight-line endpoint distance.\n\nUse matching spatial units if you want the distance to represent an ordinary Euclidean length."
          },
          {
            "heading": "Cartesian midpoint formula",
            "body": "Midpoint coordinates are the averages of matching endpoint coordinates.\n\nIn two dimensions, midpoint M = ((x₁ + x₂)/2, (y₁ + y₂)/2). In three dimensions, include (z₁ + z₂)/2 as the third coordinate.\n\nEach coordinate is averaged independently. Endpoint distance is the square root of the sum of squared differences between matching coordinates.\n\nReversing the endpoint order leaves both midpoint and distance unchanged. Identical endpoints have a midpoint equal to that same point and distance zero."
          },
          {
            "heading": "Example: coordinate averages",
            "body": "For endpoints (2, 4) and (8, 10), the midpoint is ((2 + 8)/2, (4 + 10)/2) = (5, 7). In three dimensions, endpoints (2, 4, 0) and (8, 10, 6) give (5, 7, 3).\n\nThe midpoint divides the straight segment into equal parts. These are Cartesian examples; interpreting the same numeric pair as geographic latitude and longitude would require a different model."
          },
          {
            "heading": "Cartesian geometry and coordinate scope",
            "body": "Coordinates are limited to magnitudes of one trillion and use floating-point arithmetic. Displayed results use up to 12 significant digits.\n\nNo axis rotation, coordinate-system transformation, weighting or map projection is performed. A halfway coordinate is different from a distance-weighted path midpoint when a route bends.\n\nThis tool does not calculate a midpoint on the Earth’s surface, a midpoint along a road or a center of mass with unequal masses. Spatial axes should share compatible units and scaling."
          },
          {
            "heading": "Example: another signed-coordinate pair",
            "body": "For endpoints (-6, 8) and (10, -4), midpoint is ((-6+10)/2, (8-4)/2) = (2, 2). Each endpoint is 10 units from the midpoint.\n\nAveraging signs coordinate by coordinate is important: averaging the absolute values instead would give a different point that is not halfway along the segment."
          },
          {
            "heading": "Midpoint and endpoint distance",
            "body": "The midpoint divides the straight segment into equal-length halves. The distance row measures the whole segment, so each half is one half of that value in a common Cartesian metric.\n\nThe midpoint is a location, while distance is a single nonnegative length. Do not average endpoint distances from the origin and treat that number as a midpoint coordinate; locations require matching x, y and, when used, z components."
          },
          {
            "heading": "Equal weights and geographic coordinates",
            "body": "Both endpoints have equal weight here. A center of mass for unequal masses would require a weighted calculation, even if the same two coordinate locations were used.\n\nLikewise, latitude and longitude are angular geographic coordinates, not the flat Cartesian lengths assumed by the distance formula. A point halfway along a road or a globe can differ from a coordinate-by-coordinate arithmetic mean.\n\nChoose the geometric model that matches the question."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Can I use negative coordinates?\nYes. Signs are preserved in the coordinate averages.\n\nAre identical points accepted?\nYes. The midpoint is that point and distance is zero.\n\nDoes reversing the endpoints change the answer?\nNo.\n\nCan I enter latitude and longitude?\nUse a geographic midpoint tool instead; this is Cartesian arithmetic.\n\nDoes it calculate a weighted midpoint?\nNo. Both endpoints have equal weight.\n\nIs the midpoint half the endpoint distance from each end?\nYes, along the straight Cartesian segment.\n\nDoes unequal mass change this midpoint?\nThis tool uses equal endpoint weights and does not compute an unequal-mass center."
          }
        ],
        "seo_title": "Midpoint Calculator: 2D & 3D Cartesian Coordinates | RapidCalc",
        "seo_description": "Find the midpoint between two points in 2D or 3D Cartesian coordinates, with endpoint distance, formulas and CSV.",
        "description": "Find the midpoint between two points in 2D or 3D Cartesian coordinates, with endpoint distance, formulas and CSV."
      }
    },
    {
      "slug": "momentum-calculator",
      "engine": "momentum",
      "title": "Momentum Calculator",
      "batch": 94,
      "before": {
        "sections": [
          {
            "heading": "How to use this calculator",
            "body": "Choose the quantity to solve, enter the other two and select explicit units. Mass must be positive. Velocity and momentum may be signed to describe direction along one chosen axis. Positive values refer to your positive direction; negative values refer to its opposite. Results normalize to kilograms, meters per second and kilogram-meters per second. Only inputs required for the selected calculation are active."
          },
          {
            "heading": "Formula and method",
            "body": "Classical linear momentum p = mass m × velocity v. Rearranging gives velocity v = p/m and mass m = p/v. Mass is positive, so momentum and velocity share a sign in this one-dimensional model. One newton-second is equivalent to one kilogram-meter per second. One gram-centimeter per second is 1e-5 kilogram-meters per second. Equivalence of the units does not mean that a force or collision duration has been determined."
          },
          {
            "heading": "Worked example",
            "body": "A mass of 2 kg moving at +3 m/s has momentum +6 kg·m/s. At -3 m/s the same mass has momentum -6 kg·m/s, describing the opposite direction. A momentum of -6 kg·m/s and positive mass 2 kg gives velocity -3 m/s. If momentum and velocity are both negative, their quotient still gives positive mass. A stationary positive mass has zero momentum in this reference frame."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "This is classical translational momentum for a single object along one axis. It does not include relativistic corrections, angular momentum, forces, collision energy loss or conservation across multiple bodies. Numeric limits do not validate physical applicability. Momentum or velocity may be zero when solving with a known positive mass. Mass mode rejects zero velocity because it cannot determine a unique positive mass, and rejects zero or opposite-sign quotients. Float precision applies; primary outputs are capped at magnitude 1e30 in normalized units."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Can momentum be negative? Yes. Its sign describes direction along the chosen axis.\n\nCan mass be negative? No. This model requires positive mass.\n\nWhy is zero velocity rejected in mass mode? Momentum divided by zero cannot determine a unique mass.\n\nIs N·s a valid momentum unit? Yes. It equals kg·m/s.\n\nDoes this solve a collision? No. It solves the single-object relationship p = mv."
          }
        ],
        "seo_title": "Momentum Calculator – Formulas & Examples | RapidCalc",
        "seo_description": "Calculate classical one-dimensional momentum, velocity or positive mass using p = mv, with signed values, explicit units and CSV.",
        "description": "Calculate classical one-dimensional momentum, velocity or positive mass using p = mv, with signed values, explicit units and CSV."
      },
      "after": {
        "sections": [
          {
            "heading": "Choose momentum, velocity or mass",
            "body": "Choose the quantity to solve, enter the other two and select explicit units. Mass must be positive.\n\nVelocity and momentum may be signed to describe direction along one chosen axis. Positive values refer to your positive direction; negative values refer to its opposite.\n\nResults normalize to kilograms, meters per second and kilogram-meters per second. Only inputs required for the selected calculation are active."
          },
          {
            "heading": "Classical momentum formulas",
            "body": "Classical linear momentum p = mv; velocity v = p/m; mass m = p/v.\n\nClassical linear momentum p = mass m × velocity v. Rearranging gives velocity v = p/m and mass m = p/v.\n\nMass is positive, so momentum and velocity share a sign in this one-dimensional model. One newton-second is equivalent to one kilogram-meter per second.\n\nOne gram-centimeter per second is 1e-5 kilogram-meters per second. Equivalence of the units does not mean that a force or collision duration has been determined."
          },
          {
            "heading": "Example: signs and stationary objects",
            "body": "A mass of 2 kg moving at +3 m/s has momentum +6 kg·m/s. At -3 m/s the same mass has momentum -6 kg·m/s, describing the opposite direction.\n\nA momentum of -6 kg·m/s and positive mass 2 kg gives velocity -3 m/s. If momentum and velocity are both negative, their quotient still gives positive mass.\n\nA stationary positive mass has zero momentum in this reference frame."
          },
          {
            "heading": "Momentum model and reference frame",
            "body": "This is classical translational momentum for a single object along one axis. It does not include relativistic corrections, angular momentum, forces, collision energy loss or conservation across multiple bodies.\n\nNumeric limits do not validate physical applicability. Momentum or velocity may be zero when solving with a known positive mass.\n\nMass mode rejects zero velocity because it cannot determine a unique positive mass, and rejects zero or opposite-sign quotients. Float precision applies; primary outputs are capped at magnitude 1e30 in normalized units."
          },
          {
            "heading": "Example: another equal-momentum comparison",
            "body": "A 0.5 kg object moving at 12 m/s has momentum 6 kg·m/s. Another object of 2 kg at 3 m/s has the same momentum in the same positive direction.\n\nEqual momentum does not mean equal mass or equal speed, and it does not imply equal kinetic energy."
          },
          {
            "heading": "Momentum depends on the reference frame",
            "body": "Velocity is measured relative to a chosen frame, so momentum depends on that choice as well. Keep the frame and positive-axis direction consistent when comparing objects or measurements.\n\nA negative momentum value indicates direction in this one-axis model. It is not a negative mass or a smaller magnitude by itself.\n\nThe magnitude is the absolute value, while the sign retains directional information."
          },
          {
            "heading": "Momentum is different from kinetic energy",
            "body": "Momentum is proportional to velocity, whereas classical kinetic energy is proportional to velocity squared. Two objects can share the same momentum and have different kinetic energies because their masses and speeds differ.\n\nThis tool does not infer collision damage, stopping distance or force from momentum alone. A change in momentum over an interval can be related to impulse, but solving that separate question requires information about the initial and final states or applied forces."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Can momentum be negative?\nYes. Its sign describes direction along the chosen axis.\n\nCan mass be negative?\nNo. This model requires positive mass.\n\nWhy is zero velocity rejected in mass mode?\nMomentum divided by zero cannot determine a unique mass.\n\nIs N·s a valid momentum unit?\nYes. It equals kg·m/s.\n\nDoes this solve a collision?\nNo. It solves the single-object relationship p = mv.\n\nCan two objects with different speeds have equal momentum?\nYes, if their mass-speed products match.\n\nDoes equal momentum mean equal kinetic energy?\nNo. The two quantities follow different formulas."
          }
        ],
        "seo_title": "Momentum Calculator: Mass, Velocity & Signed Momentum | RapidCalc",
        "seo_description": "Calculate classical one-dimensional momentum, velocity or positive mass using p = mv, with signed values, explicit units and CSV.",
        "description": "Calculate classical one-dimensional momentum, velocity or positive mass using p = mv, with signed values, explicit units and CSV."
      }
    },
    {
      "slug": "time-unit-converter",
      "engine": "timeconvert",
      "title": "Time Unit Converter",
      "batch": 94,
      "before": {
        "sections": [
          {
            "heading": "How to use this calculator",
            "body": "Enter a nonnegative duration and choose its source and destination units. The main answer follows the selected destination, while the table shows all eight equivalents. The Swap button exchanges the unit selections while retaining the number. Decimal input describes a fraction of the selected unit: for example, 1.5 hours means one and a half hours. This is a fixed-duration conversion rather than a clock-time or calendar calculator."
          },
          {
            "heading": "Formula and method",
            "body": "First multiply the source value by seconds per source unit. Then divide that total by seconds per destination unit. One nanosecond is 1e-9 seconds, one microsecond is 1e-6 seconds and one millisecond is 0.001 seconds. A minute is 60 seconds, an hour is 3,600 seconds, a model day is 86,400 seconds and a model week is 604,800 seconds. These fixed factors are applied consistently in every conversion direction."
          },
          {
            "heading": "Worked example",
            "body": "One hour converts to 60 minutes or 3,600 seconds. A duration of 1.5 hours is 90 minutes, not one hour fifty minutes. One week converts to 168 hours under the seven-day convention. One millisecond converts to 1,000 microseconds or one million nanoseconds. Fractional results are allowed; converting one minute to hours gives one sixtieth of an hour."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "Months and calendar years are deliberately excluded because their lengths depend on calendar choices. A fixed 24-hour day is not necessarily the elapsed duration between matching local clock times across a daylight-saving transition. Leap seconds, time zones and calendar dates are not inferred. Inputs are zero or 1e-15 through 1e15 in the selected unit. Computations use floating-point numbers, and displayed values use up to 12 significant digits. Very large quantities do not imply timing-device accuracy or measurement precision."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Is a day always 24 hours here? Yes. It is a fixed-duration unit.\n\nCan I convert months? No. Calendar months have varying lengths.\n\nDoes 1.5 hours mean 1 hour 50 minutes? No. It means 1 hour 30 minutes.\n\nDoes it convert time zones? No. It converts duration units only.\n\nDoes Swap change the entered number? No. It reverses the unit selections."
          }
        ],
        "seo_title": "Time Unit Converter – Formulas & Examples | RapidCalc",
        "seo_description": "Convert fixed durations among nanoseconds, microseconds, milliseconds, seconds, minutes, hours, 24-hour days and 7-day weeks.",
        "description": "Convert fixed durations among nanoseconds, microseconds, milliseconds, seconds, minutes, hours, 24-hour days and 7-day weeks."
      },
      "after": {
        "sections": [
          {
            "heading": "Select fixed duration units",
            "body": "Enter a nonnegative duration and choose its source and destination units. The main answer follows the selected destination, while the table shows all eight equivalents.\n\nThe Swap button exchanges the unit selections while retaining the number. Decimal input describes a fraction of the selected unit: for example, 1.5 hours means one and a half hours.\n\nThis is a fixed-duration conversion rather than a clock-time or calendar calculator."
          },
          {
            "heading": "Duration conversion factors",
            "body": "Duration in destination units = input × source seconds per unit / destination seconds per unit.\n\nFirst multiply the source value by seconds per source unit. Then divide that total by seconds per destination unit.\n\nOne nanosecond is 1e-9 seconds, one microsecond is 1e-6 seconds and one millisecond is 0.001 seconds. A minute is 60 seconds, an hour is 3,600 seconds, a model day is 86,400 seconds and a model week is 604,800 seconds.\n\nThese fixed factors are applied consistently in every conversion direction."
          },
          {
            "heading": "Example: decimal hours and small intervals",
            "body": "One hour converts to 60 minutes or 3,600 seconds. A duration of 1.5 hours is 90 minutes, not one hour fifty minutes.\n\nOne week converts to 168 hours under the seven-day convention. One millisecond converts to 1,000 microseconds or one million nanoseconds.\n\nFractional results are allowed; converting one minute to hours gives one sixtieth of an hour."
          },
          {
            "heading": "Fixed durations versus calendar time",
            "body": "Months and calendar years are deliberately excluded because their lengths depend on calendar choices. A fixed 24-hour day is not necessarily the elapsed duration between matching local clock times across a daylight-saving transition.\n\nLeap seconds, time zones and calendar dates are not inferred. Inputs are zero or 1e-15 through 1e15 in the selected unit.\n\nComputations use floating-point numbers, and displayed values use up to 12 significant digits. Very large quantities do not imply timing-device accuracy or measurement precision."
          },
          {
            "heading": "Example: another decimal-duration conversion",
            "body": "A duration of 2.25 hours is 135 minutes or 8,100 seconds. The decimal fraction 0.25 hours equals 15 minutes.\n\nA separate interval of 250 milliseconds is 0.25 seconds. Both examples illustrate scaling by a fixed unit factor rather than reading the digits after a decimal as clock minutes."
          },
          {
            "heading": "Hours:minutes notation and decimal duration",
            "body": "A clock-style entry such as 02:15 and a decimal duration such as 2.25 hours can express the same interval, but they are different input formats. This converter accepts one decimal number and one unit.\n\nConvert a minutes component to a fraction of an hour by dividing by 60. Conversely, multiply the fractional-hour part by 60 to recover minutes.\n\nDo not copy a colon-formatted duration into the numeric field or treat 2.15 hours as two hours fifteen minutes."
          },
          {
            "heading": "Why months and calendar years are excluded",
            "body": "A month can contain different numbers of days, and a calendar year can include a leap day. Giving either one a silent fixed length would answer a different question from counting between actual dates.\n\nThe day and week options here are explicitly fixed durations. If the task concerns local dates across a clock change, use date/time arithmetic with the relevant zone instead of assuming that each named calendar day has the same elapsed duration."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Is a day always 24 hours here?\nYes. It is a fixed-duration unit.\n\nCan I convert months?\nNo. Calendar months have varying lengths.\n\nDoes 1.5 hours mean 1 hour 50 minutes?\nNo. It means 1 hour 30 minutes.\n\nDoes it convert time zones?\nNo. It converts duration units only.\n\nDoes Swap change the entered number?\nNo. It reverses the unit selections.\n\nIs 2.15 hours equal to 2 hours 15 minutes?\nNo. It equals 2 hours 9 minutes.\n\nWhy is there no month option?\nA calendar month has no single fixed duration."
          }
        ],
        "seo_title": "Time Unit Converter: Seconds, Hours, Days & Weeks | RapidCalc",
        "seo_description": "Convert fixed durations among nanoseconds, microseconds, milliseconds, seconds, minutes, hours, 24-hour days and 7-day weeks.",
        "description": "Convert fixed durations among nanoseconds, microseconds, milliseconds, seconds, minutes, hours, 24-hour days and 7-day weeks."
      }
    },
    {
      "slug": "fence-calculator",
      "engine": "fence",
      "title": "Fence Calculator",
      "batch": 95,
      "before": {
        "sections": [
          {
            "heading": "How to use this calculator",
            "body": "Enter the length of one straight open fence line and the maximum spacing between post centers. Choose meters or feet for both inputs. The result shows whole posts, number of bays and an equalized bay spacing that fits the entered line. A bay is the interval between neighboring posts. Both endpoint posts are counted when the line has positive length. Use the actual centerline length rather than assuming that a property boundary measurement already matches the planned fence."
          },
          {
            "heading": "Formula and method",
            "body": "Number of bays = ceiling(line length / maximum center spacing). For a positive open line, number of posts = bays + 1. Equalized center spacing = line length / bays. Rounding bays upward makes the equalized spacing no greater than the entered maximum, subject to floating-point rounding. Zero line length returns zero bays and zero posts by convention. The model uses center-to-center spacing, not the clear opening between the edges of two posts."
          },
          {
            "heading": "Worked example",
            "body": "A 30-meter open fence line with maximum center spacing 2.5 meters gives 30/2.5 = 12 bays and 13 posts. At 31 meters, the quotient is 12.4, so the tool uses 13 bays and 14 posts. Equalized spacing is 31/13, approximately 2.38461538462 meters. The entered spacing is an editable project input; this arithmetic does not establish that such spacing is suitable for the selected fence material or loading."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "The estimate covers one straight open run. It does not handle gates, corners, closed loops, shared or existing posts, changes in terrain, end offsets or different sections automatically. Adding separate run estimates may double-count a shared endpoint. Stock panels, post widths, cutting, rails, pickets, fixings, footings and labor are not calculated. Equalized spacing is a geometric result, not a structural recommendation. Local requirements and manufacturer specifications are not inferred. Positive maximum spacing is required; supported bay count is at most one billion."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Does it include both end posts? Yes, for a positive open line.\n\nCan I use it for a closed loop? No. This model is one straight open run.\n\nIs spacing measured between post centers? Yes. It is not the clear gap between post edges.\n\nDoes it account for a gate? No. Gate layout must be handled separately.\n\nIs the entered maximum spacing a structural recommendation? No. It is your input."
          }
        ],
        "seo_title": "Fence Calculator – Formulas & Examples | RapidCalc",
        "seo_description": "Estimate post and bay counts for one straight open fence line using maximum center spacing, with equalized spacing and CSV.",
        "description": "Estimate post and bay counts for one straight open fence line using maximum center spacing, with equalized spacing and CSV."
      },
      "after": {
        "sections": [
          {
            "heading": "Measure one straight fence run",
            "body": "Enter the length of one straight open fence line and the maximum spacing between post centers. Choose meters or feet for both inputs.\n\nThe result shows whole posts, number of bays and an equalized bay spacing that fits the entered line. A bay is the interval between neighboring posts.\n\nBoth endpoint posts are counted when the line has positive length. Use the actual centerline length rather than assuming that a property boundary measurement already matches the planned fence."
          },
          {
            "heading": "Open-line post-count formula",
            "body": "For a positive open line: bays = ceiling(length / maximum spacing); posts = bays + 1.\n\nNumber of bays = ceiling(line length / maximum center spacing). For a positive open line, number of posts = bays + 1.\n\nEqualized center spacing = line length / bays. Rounding bays upward makes the equalized spacing no greater than the entered maximum, subject to floating-point rounding.\n\nZero line length returns zero bays and zero posts by convention. The model uses center-to-center spacing, not the clear opening between the edges of two posts."
          },
          {
            "heading": "Example: whole bays and equal spacing",
            "body": "A 30-meter open fence line with maximum center spacing 2.5 meters gives 30/2.5 = 12 bays and 13 posts. At 31 meters, the quotient is 12.4, so the tool uses 13 bays and 14 posts.\n\nEqualized spacing is 31/13, approximately 2.38461538462 meters. The entered spacing is an editable project input; this arithmetic does not establish that such spacing is suitable for the selected fence material or loading."
          },
          {
            "heading": "Fence layout and structural exclusions",
            "body": "The estimate covers one straight open run. It does not handle gates, corners, closed loops, shared or existing posts, changes in terrain, end offsets or different sections automatically.\n\nAdding separate run estimates may double-count a shared endpoint. Stock panels, post widths, cutting, rails, pickets, fixings, footings and labor are not calculated.\n\nEqualized spacing is a geometric result, not a structural recommendation. Local requirements and manufacturer specifications are not inferred.\n\nPositive maximum spacing is required; supported bay count is at most one billion."
          },
          {
            "heading": "Example: another bay layout",
            "body": "A 20 ft open line with maximum 6 ft center spacing requires ceiling(20/6) = 4 bays and 5 posts. Equalized spacing is 5 ft.\n\nSetting posts every 6 ft until a short final bay is a different layout with the same bay count; the calculator reports the equal-spacing arrangement rather than a stock-panel cutting plan."
          },
          {
            "heading": "Post centers and clear openings",
            "body": "A center-to-center distance includes portions of the posts themselves. A panel’s clear width between post faces may therefore differ from the entered center spacing.\n\nCheck the measurement convention before using a panel width as a post-center input.\n\nThis estimate does not subtract post thickness from every bay. It supplies a count along the centerline and an equalized center spacing.\n\nHardware offsets and panel-end details remain separate measurements."
          },
          {
            "heading": "Shared endpoints and segmented runs",
            "body": "Two separate open runs that meet at one common post may count that post twice if you add their standalone estimates unchanged. Identify which endpoint is shared before combining quantities.\n\nA gate introduces its own opening and support layout, and a closed loop has a different endpoint relationship. Those situations are outside this straight open-run model.\n\nDivide a project into appropriate pieces, then reconcile their connections rather than treating the grand total as a simple perimeter division."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Does it include both end posts?\nYes, for a positive open line.\n\nCan I use it for a closed loop?\nNo. This model is one straight open run.\n\nIs spacing measured between post centers?\nYes. It is not the clear gap between post edges.\n\nDoes it account for a gate?\nNo. Gate layout must be handled separately.\n\nIs the entered maximum spacing a structural recommendation?\nNo. It is your input.\n\nCan I use a clear panel width as center spacing automatically?\nNo. Post thickness and fittings may change the center measurement.\n\nWhy can separate runs double-count a post?\nThey may share an endpoint included by both open-run estimates."
          }
        ],
        "seo_title": "Fence Calculator: Post Count, Bays & Equal Spacing | RapidCalc",
        "seo_description": "Estimate post and bay counts for one straight open fence line using maximum center spacing, with equalized spacing and CSV.",
        "description": "Estimate post and bay counts for one straight open fence line using maximum center spacing, with equalized spacing and CSV."
      }
    },
    {
      "slug": "gravitational-potential-energy-calculator",
      "engine": "potentialenergy",
      "title": "Gravitational Potential Energy Calculator",
      "batch": 95,
      "before": {
        "sections": [
          {
            "heading": "How to use this calculator",
            "body": "Choose potential energy, height or mass. Enter the other quantities and a positive constant gravitational acceleration. Select explicit mass, height and energy units where used. Choose a zero-height reference and keep it consistent: negative height means below that reference. The main result follows the selected mode, and all normalized quantities appear in the result rows. The gravity input is editable rather than estimated from your location."
          },
          {
            "heading": "Formula and method",
            "body": "For a constant gravitational field, potential energy relative to a chosen reference is U = mgh. Mass is m, gravitational acceleration is g and signed height is h. Rearranging gives h = U/(mg) and m = U/(gh). For a change between two heights in the same constant field, the corresponding change in potential energy is mg times the height difference. Potential energy’s zero is a reference choice rather than an absolute observable value."
          },
          {
            "heading": "Worked example",
            "body": "A positive mass of 2 kg at 5 m relative to the chosen zero, using g = 9.80665 m/s², has U = 2 × 9.80665 × 5 = 98.0665 J. At -5 m, the potential energy relative to that same reference is -98.0665 J. In height mode, dividing 98.0665 J by 2 kg × 9.80665 m/s² gives 5 m. The default acceleration is an arithmetic standard-gravity example."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "The field is assumed constant over the height interval. This is not the inverse-square potential model for orbital or very large-altitude motion, and numeric input limits do not validate physical applicability. Gravity is not measured from latitude, altitude or location. The model does not calculate kinetic energy, friction, efficiency or a motion trajectory. Known positive mass permits zero height or zero energy; mass mode rejects zero height and nonpositive quotients. Computed primary quantities are capped at magnitude 1e36 in SI units; floating-point precision applies."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Can energy be negative? Yes, relative to the chosen zero-height reference.\n\nCan mass be negative? No. The model requires positive mass.\n\nDoes it find local gravity automatically? No. Enter an appropriate constant g.\n\nWhy is zero height rejected in mass mode? It cannot determine a unique positive mass.\n\nCan this calculate orbital gravitational potential? No. It uses the constant-field U = mgh model."
          }
        ],
        "seo_title": "Gravitational Potential Energy Calculator – Formulas & Examples | RapidCalc",
        "seo_description": "Calculate constant-field gravitational potential energy, signed height or positive mass using U = mgh, with explicit units and CSV.",
        "description": "Calculate constant-field gravitational potential energy, signed height or positive mass using U = mgh, with explicit units and CSV."
      },
      "after": {
        "sections": [
          {
            "heading": "Choose a height reference and solve",
            "body": "Choose potential energy, height or mass. Enter the other quantities and a positive constant gravitational acceleration.\n\nSelect explicit mass, height and energy units where used. Choose a zero-height reference and keep it consistent: negative height means below that reference.\n\nThe main result follows the selected mode, and all normalized quantities appear in the result rows. The gravity input is editable rather than estimated from your location."
          },
          {
            "heading": "Constant-field potential-energy formula",
            "body": "Constant-field potential energy relative to the chosen zero is U = mgh.\n\nFor a constant gravitational field, potential energy relative to a chosen reference is U = mgh. Mass is m, gravitational acceleration is g and signed height is h.\n\nRearranging gives h = U/(mg) and m = U/(gh). For a change between two heights in the same constant field, the corresponding change in potential energy is mg times the height difference.\n\nPotential energy’s zero is a reference choice rather than an absolute observable value."
          },
          {
            "heading": "Example: positive and negative reference heights",
            "body": "A positive mass of 2 kg at 5 m relative to the chosen zero, using g = 9.80665 m/s², has U = 2 × 9.80665 × 5 = 98.0665 J. At -5 m, the potential energy relative to that same reference is -98.0665 J.\n\nIn height mode, dividing 98.0665 J by 2 kg × 9.80665 m/s² gives 5 m. The default acceleration is an arithmetic standard-gravity example."
          },
          {
            "heading": "Uniform-gravity assumptions",
            "body": "The field is assumed constant over the height interval. This is not the inverse-square potential model for orbital or very large-altitude motion, and numeric input limits do not validate physical applicability.\n\nGravity is not measured from latitude, altitude or location. The model does not calculate kinetic energy, friction, efficiency or a motion trajectory.\n\nKnown positive mass permits zero height or zero energy; mass mode rejects zero height and nonpositive quotients. Computed primary quantities are capped at magnitude 1e36 in SI units; floating-point precision applies."
          },
          {
            "heading": "Example: another height-reference calculation",
            "body": "With mass 3 kg and g = 10 m/s², moving from height 2 m to height 7 m changes potential energy by 3 × 10 × (7-2) = 150 J. Relative to a zero at ground level, the endpoint energies are 60 J and 210 J.\n\nTheir difference is the same 150 J."
          },
          {
            "heading": "Reference energy and a change in height",
            "body": "The chosen zero changes the numerical potential energy assigned to a position. It does not change the energy difference between two positions in the same constant field.\n\nState the reference when sharing a signed energy result.\n\nFor a lifting or lowering calculation, enter the vertical height change if your question is the change in potential energy. The length of a sloped route is not the same as its vertical rise, and substituting route length would answer a different question."
          },
          {
            "heading": "Potential energy and useful output",
            "body": "The mgh result describes the gravitational potential-energy term in the stated model. It does not by itself establish the electrical energy required by a motor, which can depend on losses and other changes in the system.\n\nNor does it predict speed after a fall without an additional energy or motion model and its assumptions. Keep the gravitational energy calculation distinct from a complete device-efficiency or trajectory calculation."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Can energy be negative?\nYes, relative to the chosen zero-height reference.\n\nCan mass be negative?\nNo. The model requires positive mass.\n\nDoes it find local gravity automatically?\nNo. Enter an appropriate constant g.\n\nWhy is zero height rejected in mass mode?\nIt cannot determine a unique positive mass.\n\nCan this calculate orbital gravitational potential?\nNo. It uses the constant-field U = mgh model.\n\nDo I enter ramp length or vertical rise?\nUse vertical height relative to the chosen reference.\n\nDoes changing the zero change the energy difference between two heights?\nNo, when the same constant-field model is used consistently."
          }
        ],
        "seo_title": "Gravitational Potential Energy Calculator: U = mgh | RapidCalc",
        "seo_description": "Calculate constant-field gravitational potential energy, signed height or positive mass using U = mgh, with explicit units and CSV.",
        "description": "Calculate constant-field gravitational potential energy, signed height or positive mass using U = mgh, with explicit units and CSV."
      }
    },
    {
      "slug": "screen-size-calculator",
      "engine": "screensize",
      "title": "Screen Size Calculator",
      "batch": 95,
      "before": {
        "sections": [
          {
            "heading": "How to use this calculator",
            "body": "Enter the visible screen diagonal and choose inches or centimeters. Enter the aspect ratio as width followed by height, such as 16 and 9. The calculator reports the width and height of the flat visible rectangle, its area and centimeter equivalents. Aspect entries are proportional values rather than lengths: 16:9 and 32:18 describe the same shape. Swapping the ratio components changes the orientation to a tall rectangle."
          },
          {
            "heading": "Formula and method",
            "body": "For width-to-height ratio a:b, let width = ka and height = kb. The diagonal obeys D² = width² + height² = k²(a²+b²), so k = D/√(a²+b²). Therefore width = Da/√(a²+b²) and height = Db/√(a²+b²). Visible flat area = width × height. One inch is 2.54 centimeters. The same unit is used for diagonal, width and height, while area uses its square."
          },
          {
            "heading": "Worked example",
            "body": "A 27-inch screen with ratio 16:9 has width approximately 23.53 inches and height approximately 13.24 inches. Its width is about 59.77 centimeters. These are the mathematical dimensions of the visible rectangle under the stated aspect ratio. A square 1:1 display instead has width and height both equal to diagonal divided by √2. The diagonal alone cannot determine width without an aspect ratio."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "The model describes a flat rectangular visible area. It does not determine external product dimensions, bezel thickness, stand size, mounting holes, clearance or curved-panel measurements. Check the actual product dimensions when deciding whether equipment fits. Pixel counts, pixel density, viewing distance and image quality are not inferred. Extremely wide or tall ratios are accepted as mathematical shapes rather than product recommendations. Inputs are positive finite values within the displayed computational ranges; results use floating-point arithmetic and up to 12 significant digits."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Is the width the full monitor width? No. It is the modeled visible flat-screen width, excluding bezel.\n\nDoes aspect ratio mean resolution? No. Resolution can share a ratio but also requires pixel counts.\n\nCan I enter 32:18 instead of 16:9? Yes. Proportional ratios give the same shape.\n\nDoes it model a curved display? No. It assumes a flat rectangle.\n\nCan diagonal alone determine width? No. An aspect ratio is also required."
          }
        ],
        "seo_title": "Screen Size Calculator – Formulas & Examples | RapidCalc",
        "seo_description": "Find flat screen width, height and visible area from diagonal and width-to-height aspect ratio, with inch/cm equivalents and CSV.",
        "description": "Find flat screen width, height and visible area from diagonal and width-to-height aspect ratio, with inch/cm equivalents and CSV."
      },
      "after": {
        "sections": [
          {
            "heading": "Enter a visible diagonal and aspect ratio",
            "body": "Enter the visible screen diagonal and choose inches or centimeters. Enter the aspect ratio as width followed by height, such as 16 and 9.\n\nThe calculator reports the width and height of the flat visible rectangle, its area and centimeter equivalents. Aspect entries are proportional values rather than lengths: 16:9 and 32:18 describe the same shape.\n\nSwapping the ratio components changes the orientation to a tall rectangle."
          },
          {
            "heading": "Flat-screen dimension formulas",
            "body": "Width = D × a/√(a²+b²); height = D × b/√(a²+b²), for aspect ratio a:b.\n\nFor width-to-height ratio a:b, let width = ka and height = kb. The diagonal obeys D² = width² + height² = k²(a²+b²), so k = D/√(a²+b²).\n\nTherefore width = Da/√(a²+b²) and height = Db/√(a²+b²). Visible flat area = width × height.\n\nOne inch is 2.54 centimeters. The same unit is used for diagonal, width and height, while area uses its square."
          },
          {
            "heading": "Example: widescreen and square displays",
            "body": "A 27-inch screen with ratio 16:9 has width approximately 23.53 inches and height approximately 13.24 inches. Its width is about 59.77 centimeters.\n\nThese are the mathematical dimensions of the visible rectangle under the stated aspect ratio. A square 1:1 display instead has width and height both equal to diagonal divided by √2.\n\nThe diagonal alone cannot determine width without an aspect ratio."
          },
          {
            "heading": "Visible area and product-fit limits",
            "body": "The model describes a flat rectangular visible area. It does not determine external product dimensions, bezel thickness, stand size, mounting holes, clearance or curved-panel measurements.\n\nCheck the actual product dimensions when deciding whether equipment fits. Pixel counts, pixel density, viewing distance and image quality are not inferred.\n\nExtremely wide or tall ratios are accepted as mathematical shapes rather than product recommendations. Inputs are positive finite values within the displayed computational ranges; results use floating-point arithmetic and up to 12 significant digits."
          },
          {
            "heading": "Example: another aspect-ratio comparison",
            "body": "A 20-inch square display has width and height 20/√2, about 14.1421 inches each, with area 200 square inches. A 20-inch 16:9 display has the same diagonal but a different width, height and area.\n\nA diagonal comparison alone therefore does not establish equal visible dimensions."
          },
          {
            "heading": "Diagonal size and visible area",
            "body": "Diagonal is one corner-to-opposite-corner length. Area depends on both dimensions, so displays with the same diagonal can offer different visible areas when their aspect ratios differ.\n\nWhen comparing two sizes at the same aspect ratio, linear dimensions scale with diagonal and area scales with its square. A 20% larger diagonal gives 1.2 times the width and height and 1.44 times the flat visible area, rather than only 20% more area."
          },
          {
            "heading": "Physical dimensions and pixel resolution",
            "body": "Aspect ratio describes shape, while resolution describes how many pixels are arranged across that shape. A 16:9 ratio does not specify a particular pixel count or physical screen size.\n\nFor desk or cabinet fit, use the manufacturer’s external dimensions after calculating visible geometry. A bezel or stand may extend beyond the visible rectangle, and a curved product may use a measurement convention that this flat model does not represent."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Is the width the full monitor width?\nNo. It is the modeled visible flat-screen width, excluding bezel.\n\nDoes aspect ratio mean resolution?\nNo. Resolution can share a ratio but also requires pixel counts.\n\nCan I enter 32:18 instead of 16:9?\nYes. Proportional ratios give the same shape.\n\nDoes it model a curved display?\nNo. It assumes a flat rectangle.\n\nCan diagonal alone determine width?\nNo. An aspect ratio is also required.\n\nDoes a 20% larger diagonal mean 20% more area?\nAt the same aspect ratio it gives 44% more area.\n\nCan two screens have the same diagonal but different widths?\nYes, when their aspect ratios differ."
          }
        ],
        "seo_title": "Screen Size Calculator: Diagonal, Width & Height | RapidCalc",
        "seo_description": "Find flat screen width, height and visible area from diagonal and width-to-height aspect ratio, with inch/cm equivalents and CSV.",
        "description": "Find flat screen width, height and visible area from diagonal and width-to-height aspect ratio, with inch/cm equivalents and CSV."
      }
    },
    {
      "slug": "rectangular-prism-calculator",
      "engine": "rectprism",
      "title": "Rectangular Prism Calculator",
      "batch": 95,
      "before": {
        "sections": [
          {
            "heading": "How to use this calculator",
            "body": "Enter the length, width and height of a right rectangular prism, also called a cuboid. Choose one unit that applies to all three inputs. The main result is volume, with separate rows for total surface area, the corner-to-opposite-corner space diagonal, total length of all twelve edges and base area. Dimensions must be positive. This calculator does not mix different units within one set of dimensions."
          },
          {
            "heading": "Formula and method",
            "body": "Volume V = length × width × height. Total surface area S = 2(length×width + length×height + width×height), accounting for all six closed faces. The space diagonal is √(length² + width² + height²). There are four edges of each dimension, so the sum of all twelve edges is 4(length + width + height). Base area is length × width. Volume uses cubic units; area uses square units; edge lengths and diagonal use length units."
          },
          {
            "heading": "Worked example",
            "body": "A cuboid 3 m long, 4 m wide and 5 m high has volume 60 m³. Its total surface area is 2(12 + 15 + 20) = 94 m². The space diagonal is √50, approximately 7.07106781187 m. The sum of all edges is 4(3 + 4 + 5) = 48 m. A cube is a special case where all dimensions match: for edge 2 cm, volume is 8 cm³ and surface area is 24 cm²."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "The shape is assumed to have rectangular faces and perpendicular edges. A slanted prism or irregular box needs another model. The surface area includes all six faces; an open-top container would have a different material area. External dimensions do not determine usable internal capacity without wall thickness, and no such adjustment is applied. Material cutting, packing, weight, price, waste and structural design are outside the calculation. Each dimension is 1e-9 through 1e9 in the selected unit. Floating-point precision applies; no physical suitability is inferred from the computational ranges."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Is a cuboid the same shape here? Yes. This tool models a right rectangular prism.\n\nDoes surface area include a lid? Yes. All six faces are counted.\n\nIs the space diagonal a face diagonal? No. It joins opposite corners through the solid.\n\nCan I enter each dimension in a different unit? No. Convert them to the same selected unit first.\n\nDoes it calculate internal capacity? Only the geometric volume of the entered dimensions, without wall-thickness adjustment."
          }
        ],
        "seo_title": "Rectangular Prism Calculator – Formulas & Examples | RapidCalc",
        "seo_description": "Calculate cuboid volume, total surface area, space diagonal and total edge length from three positive dimensions in one shared unit.",
        "description": "Calculate cuboid volume, total surface area, space diagonal and total edge length from three positive dimensions in one shared unit."
      },
      "after": {
        "sections": [
          {
            "heading": "Enter three cuboid dimensions",
            "body": "Enter the length, width and height of a right rectangular prism, also called a cuboid. Choose one unit that applies to all three inputs.\n\nThe main result is volume, with separate rows for total surface area, the corner-to-opposite-corner space diagonal, total length of all twelve edges and base area. Dimensions must be positive.\n\nThis calculator does not mix different units within one set of dimensions."
          },
          {
            "heading": "Rectangular-prism formulas",
            "body": "V = lwh; closed surface area S = 2(lw + lh + wh).\n\nVolume V = length × width × height. Total surface area S = 2(length×width + length×height + width×height), accounting for all six closed faces.\n\nThe space diagonal is √(length² + width² + height²). There are four edges of each dimension, so the sum of all twelve edges is 4(length + width + height).\n\nBase area is length × width. Volume uses cubic units; area uses square units; edge lengths and diagonal use length units."
          },
          {
            "heading": "Example: volume, area and diagonal",
            "body": "A cuboid 3 m long, 4 m wide and 5 m high has volume 60 m³. Its total surface area is 2(12 + 15 + 20) = 94 m².\n\nThe space diagonal is √50, approximately 7.07106781187 m. The sum of all edges is 4(3 + 4 + 5) = 48 m.\n\nA cube is a special case where all dimensions match: for edge 2 cm, volume is 8 cm³ and surface area is 24 cm²."
          },
          {
            "heading": "Closed faces and measurement conventions",
            "body": "The shape is assumed to have rectangular faces and perpendicular edges. A slanted prism or irregular box needs another model.\n\nThe surface area includes all six faces; an open-top container would have a different material area. External dimensions do not determine usable internal capacity without wall thickness, and no such adjustment is applied.\n\nMaterial cutting, packing, weight, price, waste and structural design are outside the calculation. Each dimension is 1e-9 through 1e9 in the selected unit.\n\nFloating-point precision applies; no physical suitability is inferred from the computational ranges."
          },
          {
            "heading": "Example: another open-face comparison",
            "body": "A box with geometric dimensions 10 cm by 8 cm by 5 cm has volume 400 cm³ and closed surface area 340 cm². If one 10-by-8 cm face is omitted, the remaining face area would be 260 cm².\n\nThe calculator’s surface row remains the closed six-face result; it does not make that deduction automatically."
          },
          {
            "heading": "Square units and cubic units",
            "body": "Area and volume scale differently when units change. Ten centimeters equals one tenth of a meter, but 1 cm² equals 0.0001 m² and 1 cm³ equals 0.000001 m³.\n\nApply the square or cube to the conversion factor, not just to the unit label.\n\nUse one selected length unit for all three inputs. The resulting area and volume then follow consistently from that common unit.\n\nA mixed entry such as length in feet and width in inches would be incorrect unless converted first."
          },
          {
            "heading": "External size and usable capacity",
            "body": "Outer dimensions describe the external geometric envelope, while inner dimensions describe an internal region. Wall thickness, rounded corners and internal fittings can reduce usable capacity relative to an outer-volume calculation.\n\nIf you want a geometric inner volume, enter measured internal dimensions. The tool does not derive them from outer dimensions or decide which measurement is appropriate.\n\nMaterial estimates can also need open-face deductions and cutting allowances beyond the closed surface total."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Is a cuboid the same shape here?\nYes. This tool models a right rectangular prism.\n\nDoes surface area include a lid?\nYes. All six faces are counted.\n\nIs the space diagonal a face diagonal?\nNo. It joins opposite corners through the solid.\n\nCan I enter each dimension in a different unit?\nNo. Convert them to the same selected unit first.\n\nDoes it calculate internal capacity?\nOnly the geometric volume of the entered dimensions, without wall-thickness adjustment.\n\nCan I convert cubic units using only the length factor?\nNo. Cube the length conversion factor.\n\nShould I enter inside or outside dimensions?\nUse the dimensions of the geometric region you want to calculate; the tool does not adjust wall thickness."
          }
        ],
        "seo_title": "Rectangular Prism Calculator: Volume, Area & Diagonal | RapidCalc",
        "seo_description": "Calculate cuboid volume, total surface area, space diagonal and total edge length from three positive dimensions in one shared unit.",
        "description": "Calculate cuboid volume, total surface area, space diagonal and total edge length from three positive dimensions in one shared unit."
      }
    },
    {
      "slug": "bike-gear-calculator",
      "engine": "bikegear",
      "title": "Bike Gear Calculator",
      "batch": 95,
      "before": {
        "sections": [
          {
            "heading": "How to use this calculator",
            "body": "Enter whole tooth counts for one front chainring and one rear sprocket. Enter the rolling circumference of the driven wheel, choose its unit and enter crank cadence in revolutions per minute. The main answer is the simple front-to-rear gear ratio. Additional rows show development, modeled speed in kilometers per hour and miles per hour, and rear-wheel revolutions per minute. Use measured rolling circumference when suitable; wheel diameter and circumference are different quantities."
          },
          {
            "heading": "Formula and method",
            "body": "Simple chain-drive ratio R = front chainring teeth / rear sprocket teeth. With the drivetrain engaged, wheel revolutions per crank revolution equal R. Development, or distance traveled per crank revolution, is wheel rolling circumference × R. Speed in meters per second = development × crank rpm / 60. Multiply m/s by 3.6 for km/h or divide by 0.44704 for mph. This model has no additional internal hub or reduction ratio."
          },
          {
            "heading": "Worked example",
            "body": "With 50 front teeth, 17 rear teeth and circumference 2,105 mm, ratio is 50/17, approximately 2.94117647059. Development is 2.105 × 50/17, approximately 6.19117647059 meters per crank revolution. At 90 crank rpm, modeled speed is approximately 33.4323529412 km/h. Zero cadence gives zero modeled speed under the engaged-drive assumption. The tooth counts, circumference and cadence are editable examples rather than equipment or training recommendations."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "The model assumes a simple engaged chain drive and rolling without slip. Internal gear hubs, planetary or reduction drives, multiple power paths, coasting and motor assistance are not represented. Circumference measurement, tire loading and actual conditions can change real travel per revolution. Aerodynamic drag, slope, power, drivetrain losses, traction and achievable rider cadence are not inferred. This does not determine gear compatibility, gain ratio, bike fit or a suitable cadence. Computational limits allow mathematical inputs and do not validate an actual drivetrain."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Is circumference the same as wheel diameter? No. Enter rolling distance for one wheel revolution.\n\nDoes it support an internal gear hub? No. Only the simple chainring-to-sprocket ratio is included.\n\nDoes the speed include coasting? No. It assumes the drivetrain remains engaged at the entered cadence.\n\nIs modeled speed a performance prediction? No. Power, drag, terrain and rider capability are not modeled.\n\nCan tooth counts have decimals? No. Enter positive whole teeth."
          }
        ],
        "seo_title": "Bike Gear Calculator – Formulas & Examples | RapidCalc",
        "seo_description": "Calculate simple bicycle gear ratio, development per crank revolution and modeled speed from tooth counts, rolling circumference and cadence.",
        "description": "Calculate simple bicycle gear ratio, development per crank revolution and modeled speed from tooth counts, rolling circumference and cadence."
      },
      "after": {
        "sections": [
          {
            "heading": "Enter one chainring and sprocket pair",
            "body": "Enter whole tooth counts for one front chainring and one rear sprocket. Enter the rolling circumference of the driven wheel, choose its unit and enter crank cadence in revolutions per minute.\n\nThe main answer is the simple front-to-rear gear ratio. Additional rows show development, modeled speed in kilometers per hour and miles per hour, and rear-wheel revolutions per minute.\n\nUse measured rolling circumference when suitable; wheel diameter and circumference are different quantities."
          },
          {
            "heading": "Gear development and speed formulas",
            "body": "Gear ratio = front teeth / rear teeth; development = circumference × ratio.\n\nSimple chain-drive ratio R = front chainring teeth / rear sprocket teeth. With the drivetrain engaged, wheel revolutions per crank revolution equal R.\n\nDevelopment, or distance traveled per crank revolution, is wheel rolling circumference × R. Speed in meters per second = development × crank rpm / 60.\n\nMultiply m/s by 3.6 for km/h or divide by 0.44704 for mph. This model has no additional internal hub or reduction ratio."
          },
          {
            "heading": "Example: tooth counts and cadence",
            "body": "With 50 front teeth, 17 rear teeth and circumference 2,105 mm, ratio is 50/17, approximately 2.94117647059. Development is 2.105 × 50/17, approximately 6.19117647059 meters per crank revolution.\n\nAt 90 crank rpm, modeled speed is approximately 33.4323529412 km/h. Zero cadence gives zero modeled speed under the engaged-drive assumption.\n\nThe tooth counts, circumference and cadence are editable examples rather than equipment or training recommendations."
          },
          {
            "heading": "Simple drivetrain assumptions",
            "body": "The model assumes a simple engaged chain drive and rolling without slip. Internal gear hubs, planetary or reduction drives, multiple power paths, coasting and motor assistance are not represented.\n\nCircumference measurement, tire loading and actual conditions can change real travel per revolution. Aerodynamic drag, slope, power, drivetrain losses, traction and achievable rider cadence are not inferred.\n\nThis does not determine gear compatibility, gain ratio, bike fit or a suitable cadence. Computational limits allow mathematical inputs and do not validate an actual drivetrain."
          },
          {
            "heading": "Example: another simple-drive calculation",
            "body": "With a 40-tooth front ring and 20-tooth rear sprocket, ratio is 2:1. A wheel circumference of 2.1 m gives 4.2 m per crank revolution.\n\nAt 60 crank rpm, modeled travel is 4.2 m/s, or 15.12 km/h. Doubling both tooth counts preserves the ratio and modeled development in this simple model."
          },
          {
            "heading": "Changing front and rear tooth counts",
            "body": "At fixed wheel circumference, a larger front-to-rear ratio increases distance per crank revolution. Increasing the front count raises that ratio; increasing the rear count lowers it.\n\nThis describes geometric development rather than the effort a rider will experience.\n\nEqual ratios can come from different tooth-count pairs. The calculator does not assess whether those parts fit a particular drivetrain or share the same chain behavior.\n\nCompatibility and mechanical setup require information beyond the ratio."
          },
          {
            "heading": "Cadence, wheel rotation and actual travel",
            "body": "Cadence is crank revolutions per minute, not wheel revolutions per minute. Multiplying by the ratio gives wheel rpm only under the simple engaged-drive assumption.\n\nEntering wheel rpm into the cadence field would apply the ratio twice.\n\nThe speed row is a geometric conversion using the supplied rolling circumference. Coasting or another internal transmission ratio breaks that direct relationship.\n\nActual riding capability and conditions are not inferred from the calculated speed."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Is circumference the same as wheel diameter?\nNo. Enter rolling distance for one wheel revolution.\n\nDoes it support an internal gear hub?\nNo. Only the simple chainring-to-sprocket ratio is included.\n\nDoes the speed include coasting?\nNo. It assumes the drivetrain remains engaged at the entered cadence.\n\nIs modeled speed a performance prediction?\nNo. Power, drag, terrain and rider capability are not modeled.\n\nCan tooth counts have decimals?\nNo. Enter positive whole teeth.\n\nIs cadence wheel rpm?\nNo. It is crank rpm in this tool.\n\nWill doubling both tooth counts change the simple ratio?\nNo. Their quotient remains the same."
          }
        ],
        "seo_title": "Bike Gear Calculator: Ratio, Development & Cadence | RapidCalc",
        "seo_description": "Calculate simple bicycle gear ratio, development per crank revolution and modeled speed from tooth counts, rolling circumference and cadence.",
        "description": "Calculate simple bicycle gear ratio, development per crank revolution and modeled speed from tooth counts, rolling circumference and cadence."
      }
    }
  ]
}
JSON, true, 512, JSON_THROW_ON_ERROR);
