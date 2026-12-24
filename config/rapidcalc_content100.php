<?php
return json_decode(<<<'JSON'
{
  "version": "V100",
  "items": [
    {
      "slug": "ratio-calculator",
      "engine": "ratio",
      "title": "Ratio Calculator",
      "before": {
        "sections": [
          {
            "heading": "How to use the ratio calculator",
            "body": "1. Enter the first quantity in First value (A).\n2. Enter the second quantity in Second value (B). Keep both values in the same units when comparing like quantities.\n3. Read the simplified ratio in the results panel. Results update as you type.\n4. Change the multiplier to generate a scaled ratio. Choose a positive multiplier for a meaningful equivalent ratio.\n5. Select Reset to return to the sample values of 12 and 18.\n\nUse this calculator for recipes, classroom exercises, scale drawings and other comparisons of two non-negative quantities. The order matters: a ratio of flour to sugar is different from a ratio of sugar to flour."
          },
          {
            "heading": "Formula and methodology",
            "body": "For integer inputs A and B, the simplified ratio is (A ÷ g):(B ÷ g), where g is the greatest common divisor of the two values. Dividing both terms by the same nonzero number preserves their proportion.\n\nFor finite decimals, the calculator first multiplies both values by a common power of ten to form integers. It then finds their greatest common divisor using the Euclidean algorithm and divides both terms by that divisor.\n\nAn equivalent ratio is formed by multiplying both simplified terms by the same positive multiplier k. If the simplified ratio is a:b, the scaled result is (a × k):(b × k). Zero and negative multipliers are rejected because they do not preserve a valid non-negative proportion."
          },
          {
            "heading": "Example 1: Scaling a recipe",
            "body": "A recipe uses 300 grams of flour and 200 grams of sugar. Enter 300 as A and 200 as B. Their greatest common divisor is 100, so the flour-to-sugar ratio simplifies to 3:2. For every three parts of flour, use two parts of sugar.\n\nIf you need 600 grams of flour, keeping the same ratio requires 400 grams of sugar. In the calculator, a multiplier of 200 applied to 3:2 produces 600:400. The simplified ratio describes the proportion; the scaled values describe quantities in your chosen unit."
          },
          {
            "heading": "Example 2: Comparing decimal quantities",
            "body": "Suppose a mixture contains 1.5 litres of one liquid and 2.25 litres of another. Multiplying both quantities by 100 gives 150:225. Their greatest common divisor is 75, giving the simplified ratio 2:3.\n\nThe total mixture contains five equal parts, of which the first liquid contributes two. Its share of the total is therefore 2 ÷ 5 = 40%. This differs from dividing the first quantity by the second: 2 ÷ 3 compares the two liquids directly rather than measuring a share of their combined total."
          },
          {
            "heading": "Accuracy and input limits",
            "body": "Enter non-negative finite numbers, with at least one value greater than zero. Negative values and the ratio 0:0 are rejected. One zero term is supported: 0:5 simplifies to 0:1.\n\nThe engine accepts up to eight decimal places and rejects inputs whose scaled integers exceed JavaScript’s safe integer range. Equivalent values are displayed to up to 12 significant digits, so decimal results may be rounded. For measured quantities, the calculator does not assess measurement uncertainty or convert units automatically."
          },
          {
            "heading": "Frequently asked questions",
            "body": "What does a ratio of 2:3 mean?\nIt means two parts of the first quantity for every three parts of the second. It does not mean the first quantity is two-thirds of the combined total.\n\nCan I use different units?\nConvert comparable measurements into the same unit first. For example, convert metres to centimetres before comparing a length of 1 metre with 50 centimetres.\n\nIs 4:6 the same proportion as 2:3?\nYes. Dividing both terms of 4:6 by two gives 2:3.\n\nCan the calculator simplify decimals?\nYes, within the decimal-place and safe-integer limits explained above.\n\nDoes reversing the inputs change the answer?\nYes. Reversing 12:18 changes its simplified ratio from 2:3 to 3:2."
          }
        ]
      },
      "after": {
        "sections": [
          {
            "heading": "Choose a ratio calculation",
            "body": "Choose Simplify to reduce two or three quantities, Compare to check whether two ratios describe the same proportion, Scale to multiply or divide every original term, or Find a missing value for a two-term proportion. Keep the order of terms consistent throughout the problem. Flour:sugar and sugar:flour describe different comparisons.\n\nEnter comparable quantities in the same units before calculating. For example, convert one metre to 100 centimetres before comparing it with 50 centimetres. The calculator performs ratio arithmetic; it does not automatically convert measurement units or decide which quantities belong in the comparison."
          },
          {
            "heading": "Exact reduction and proportion formulas",
            "body": "Simplified ratio = each integer term ÷ their greatest common divisor. For A:B = C:D, A × D = B × C.\n\nThe engine converts supported decimal inputs into rational numbers and uses BigInt integer reduction. It normalizes the first nonzero sign, so a common negative factor does not create a different simplified proportion. Simplification and equivalence comparisons use this exact representation of the entered JavaScript numbers. A solved missing value and scaled decimal outputs can require rounding; those displayed values use up to 12 significant digits."
          },
          {
            "heading": "Example 1: recipe quantities and total parts",
            "body": "A recipe contains 300 grams of flour and 200 grams of sugar. Their greatest common divisor is 100, so 300:200 simplifies to 3:2. There are five combined parts: flour represents 3/5 = 60% of the mixture, while sugar represents 2/5 = 40%.\n\nTo make a batch with 600 grams of flour, the corresponding sugar amount is 400 grams. In Scale mode, multiplying the original 300:200 by two produces 600:400. Scaling acts on the original quantities, whereas simplification removes their common factor."
          },
          {
            "heading": "Example 2: solve the missing fourth term",
            "body": "For 3:5 = 12:D, select the fourth term as the unknown and enter the other three values. Cross multiplication gives 3D = 5 × 12, hence D = 20. The completed proportion is 3:5 = 12:20.\n\nCheck by dividing both terms of 12:20 by four. Both ratios reduce to 3:5. Missing-value solving requires nonzero denominator terms and a uniquely determined answer; an equation involving zero can instead be inconsistent or have infinitely many solutions."
          },
          {
            "heading": "Three terms, zero terms and signed inputs",
            "body": "Two- and three-term simplification and comparison are supported. For example, 6:9:12 reduces to 2:3:4. A zero term is allowed when at least one term is nonzero: 0:5 becomes 0:1. An all-zero ratio cannot define a proportion.\n\nSigned arithmetic is supported. For example, −2:4 normalizes to 1:−2. A signed ratio is a mathematical relationship; recipes and physical mixtures ordinarily require quantities that make sense in their actual context. A scale factor must be positive."
          },
          {
            "heading": "Compare ratios without confusing their meaning",
            "body": "Compare mode reduces each ratio before checking equivalence. Thus 1.5:2.25 and 2:3 match, even though their original quantities differ. Equivalence says nothing about their combined totals or whether two measurements have the same units.\n\nA part-to-part ratio also differs from a part-to-whole fraction. In 2:3, the first term is two thirds of the second term, but two fifths of the combined total. Identify the requested comparison before turning a ratio into a percentage."
          },
          {
            "heading": "Supported precision and practical checks",
            "body": "Inputs must be finite, within ±1 trillion and representable with at most 12 decimal places under the engine’s decimal conversion. Browser number handling happens before exact reduction, so the tool cannot recover extra digits already lost when a very long number becomes a JavaScript number.\n\nKeep unrounded source quantities when possible. Do not repeatedly copy rounded missing-value results into subsequent calculations if exact fractions are required. The calculator does not assess measurement uncertainty, choose a drawing scale or certify a mixture specification."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Can I simplify three quantities?\nYes. Select three terms for simplification, scaling or comparison. Missing-value solving uses a two-term proportion.\n\nAre negative terms accepted?\nYes. The first nonzero sign is normalized; check whether signed quantities fit your situation.\n\nCan both terms be zero?\nNo. An all-zero ratio is undefined. A single zero term can be simplified.\n\nDoes Scale multiply the simplified result?\nScale mode applies the selected factor to every original term.\n\nDoes changing units convert my numbers?\nNo. Convert comparable quantities before entering them.\n\nWhy is a solved value rounded?\nSome missing values have recurring decimal expansions; displayed solved values use up to 12 significant digits.\n\nIs 2:3 equal to 40%?\nThe first term is 40% of the combined five parts; its ratio to the second term is 2/3."
          }
        ]
      },
      "required_features": [
        "BigInt",
        "missing",
        "compare",
        "scale"
      ]
    },
    {
      "slug": "time-calculator",
      "engine": "time",
      "title": "Time Calculator",
      "before": {
        "sections": [
          {
            "heading": "How to use the time calculator",
            "body": "Choose add, subtract, multiply or divide. Enter the first duration in minutes. For addition and subtraction, the second value is also a duration in minutes. For multiplication and division, it is a unitless factor.\n\nEnter 90 and 45 with Add to get 2 hours and 15 minutes. The calculation updates as you type. Reset restores the starting example."
          },
          {
            "heading": "Formula and methodology",
            "body": "Durations are converted using 60 seconds per minute and 60 minutes per hour. Addition uses A + B; subtraction uses A − B. Multiplication uses A × k; division uses A ÷ k.\n\nThe final duration is rounded to the nearest whole second. The displayed total minutes is derived from that rounded result, so very small fractions of a second may display as zero."
          },
          {
            "heading": "Example: planning work sessions",
            "body": "A 90-minute session followed by a 45-minute session totals 135 minutes, or 2 hours and 15 minutes. A 90-minute session repeated twice totals 180 minutes, or 3 hours."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "Inputs must be non-negative finite values. A subtraction result may be negative. Division by zero is rejected. Durations that exceed safe integer precision in seconds are rejected.\n\nThis tool does not calculate time zones, daylight-saving changes, dates or clock times. Enter 90 for one hour and thirty minutes, not 1.30. A decimal of 1.5 minutes means 90 seconds."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Can the result exceed 24 hours?\nYes. These are durations, so hours do not wrap at midnight.\n\nCan I enter seconds?\nExpress seconds as fractional minutes. For example, 30 seconds is 0.5 minutes.\n\nCan I subtract a larger duration?\nYes. The result is shown as a negative duration.\n\nWhy is the result rounded?\nThe display uses whole seconds to keep the result readable."
          }
        ]
      },
      "after": {
        "sections": [
          {
            "heading": "Set the duration operation and units",
            "body": "Choose Add, Subtract, Multiply or Divide. For addition and subtraction, select the unit for each duration independently. The upgraded form supports seconds, minutes, hours and days. For multiplication and division, the second number is a unitless factor, so its duration-unit selection does not change the calculation.\n\nChoose whole-second or millisecond precision for the displayed result. Enter decimal quantities as decimals of the selected unit: 1.5 hours means one hour thirty minutes, while 1.30 hours means one hour eighteen minutes. Do not enter a clock-style hours-and-minutes notation into a decimal number field."
          },
          {
            "heading": "Duration arithmetic and conversion formula",
            "body": "Add: T = A + B. Subtract: T = A − B. Multiply: T = A × k. Divide: T = A ÷ k.\n\nThe engine converts durations into seconds before applying the operation. One minute is 60 seconds, one hour is 3,600 seconds and a modeled day is exactly 86,400 seconds. It then rounds to the selected precision and decomposes the result into days, hours, minutes and seconds. Total hours, minutes and seconds are derived from that same rounded duration, keeping the displayed summaries consistent."
          },
          {
            "heading": "Example 1: add durations with different units",
            "body": "A task takes 1.5 hours and a second task takes 45 minutes. Select Add, use hours for the first duration and minutes for the second. The result is 2 hours 15 minutes, equivalent to 135 minutes or 8,100 seconds.\n\nThis is elapsed work time. If the tasks overlap, adding their durations will not give the time between the first start and last finish. Include breaks separately if you want them counted in a total elapsed-duration estimate."
          },
          {
            "heading": "Example 2: divide a short interval",
            "body": "Divide one second by three. With millisecond precision the displayed result is 0.333 seconds. Three copies of that displayed value total 0.999 seconds because the original one-third second has been rounded. Whole-second precision instead rounds the single result to zero seconds.\n\nFor another example, multiplying 90 minutes by two gives 180 minutes or three hours. The second input is two repetitions, not two minutes. This distinction prevents a unit label from being mistaken for part of the multiplication formula."
          },
          {
            "heading": "Negative results and durations above one day",
            "body": "Inputs must be nonnegative, but subtraction can produce a negative duration. Subtracting two hours from one hour gives minus one hour. The sign applies to the whole duration rather than to each displayed component separately.\n\nResults do not wrap at midnight. A total of 26 hours is displayed as one day and two hours. Here a day always means 24 elapsed hours. It does not mean a particular calendar day, which may have a different local clock duration during a daylight-saving transition."
          },
          {
            "heading": "Rounding, limits and repeated calculations",
            "body": "The engine rounds once at the selected output precision. Tiny intervals can therefore become zero, and copying a rounded interval into another calculation can accumulate differences. Retain the original inputs when an exact repeated total matters.\n\nValues must be finite and the rounded internal tick count must fit safe integer precision. Very large durations are rejected. Around exactly half a rounding unit, JavaScript Math.round rounds toward positive infinity; a negative half-unit tie is therefore closer to zero. This convention concerns numerical rounding, not payroll or timekeeping policy."
          },
          {
            "heading": "Use dates and clock times in the appropriate tool",
            "body": "This calculator handles durations rather than clock times. It does not know a start date, local time zone, work schedule, calendar-month length or daylight-saving rule. Adding two hours to a duration is different from asking when a flight arrives in another country.\n\nUse a date or work-hours tool when endpoints, overnight shifts, unpaid breaks or a calendar schedule are part of the question. Before transferring a result to a timesheet, follow the rounding and break rules used by that timesheet."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Can I add hours to minutes?\nYes. Choose each input unit separately when adding or subtracting.\n\nDoes the second unit matter when multiplying?\nNo. The second number is a unitless factor for multiplication and division.\n\nCan I divide by zero?\nNo. A duration divided by zero is undefined.\n\nCan the result be negative?\nYes. Subtracting a larger duration gives a negative result.\n\nWhy does a very short result display zero?\nIt may be smaller than half the selected rounding unit. Try millisecond precision.\n\nDoes one day always mean 24 hours?\nYes in this duration model. Calendar days and time zones are outside its scope.\n\nDoes this calculate clock arrival times?\nNo. It calculates elapsed-duration arithmetic only."
          }
        ]
      },
      "required_features": [
        "a_unit",
        "b_unit",
        "millisecond"
      ]
    },
    {
      "slug": "percentage-calculator",
      "engine": "percentage",
      "title": "Percentage Calculator",
      "before": {
        "sections": [
          {
            "heading": "How to use this calculator",
            "body": "Enter a percentage and a base number. The tool calculates that percentage of the base. For example, 20 and 250 produce 50. Results update in your browser without sending input values to a calculation server."
          },
          {
            "heading": "Formula and methodology",
            "body": "Result = (percentage ÷ 100) × base number. Dividing by 100 converts percent to a decimal fraction. Multiplying that fraction by the base gives the requested portion."
          },
          {
            "heading": "Example: calculating a discount",
            "body": "For a 20% discount on an item priced at 250, enter 20 and 250. The result is a discount amount of 50. To find the final price, subtract 50 from 250 to get 200. This engine displays the percentage amount, not the final price."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "Negative numbers and percentages above 100 are supported. Displayed results use up to 12 significant digits and may be rounded. This is a percentage-of-number tool, not a percentage-change or reverse-percentage calculator. Currency-specific rounding is not applied."
          },
          {
            "heading": "Frequently asked questions",
            "body": "What is 12.5% of 80?\nThe result is 10, because 0.125 × 80 = 10.\n\nCan I use a percentage above 100?\nYes. For example, 150% of 20 is 30.\n\nDoes this calculate percentage change?\nNo. Percentage change uses a different formula based on old and new values."
          }
        ]
      },
      "after": {
        "sections": [
          {
            "heading": "Choose the percentage question first",
            "body": "The upgraded Percentage Calculator supports six questions: percentage of a number, one number as a percentage of another, finding the whole from a part and percentage, adding a percentage, subtracting a percentage, and percentage change. Choose the mode that matches your question before entering values.\n\nThe base means the whole in a part-of calculation and the original value in a change calculation. Keep compared quantities in the same units. A price in dollars and a price in euros cannot be compared correctly without converting them to a common currency first; this tool does not obtain exchange rates."
          },
          {
            "heading": "Percentage formulas and denominators",
            "body": "Part = whole × p/100. Percentage = 100 × part/whole. Whole = 100 × part/p.\n\nAdd or subtract a percentage with whole × (1 ± p/100). Percentage change is 100 × (new − original)/original. Each denominator belongs to a different question. A percentage sign means per hundred, so 12.5% corresponds to 0.125 in multiplication. Read the displayed formula to verify the inputs were assigned to the intended roles."
          },
          {
            "heading": "Example 1: a discount amount and final price",
            "body": "An item costs 250 and is reduced by 20%. Percentage-of mode gives a reduction amount of 250 × 20/100 = 50. Subtract mode gives the final price directly: 250 × (1 − 0.20) = 200. These are different answers to different questions.\n\nIf a further 10% reduction applies to the reduced 200, the next price is 180. The total reduction from 250 is 70, or 28%. Sequential percentage changes should be applied one after another; adding 20 and 10 would incorrectly suggest a 30% reduction."
          },
          {
            "heading": "Example 2: reverse a percentage and measure change",
            "body": "If 45 is 15% of a total, choose Find the whole. The total is 45 × 100/15 = 300. Check by calculating 15% of 300, which returns 45. This inverse question cannot be answered by taking 15% of 45.\n\nIf a count rises from 80 to 100, choose Percentage change. The change is 100 × (100 − 80)/80 = 25%. Reversing the journey gives a decrease of 20%, because the original value is then 100 rather than 80."
          },
          {
            "heading": "Percentage points versus relative percentage change",
            "body": "A rate moving from 20% to 25% increases by five percentage points. Relative to the original rate, it increases by 5/20 × 100 = 25%. The same change can therefore be described by two different numbers, each with a different meaning.\n\nThis calculator’s change mode reports relative percentage change. Subtract rate values directly to find the percentage-point difference. Do not label a relative percentage answer as percentage points, or use a percentage-point difference as though it were a relative growth rate."
          },
          {
            "heading": "Zero denominators and signed arithmetic",
            "body": "Finding a part as a percentage of a zero whole is undefined. A zero percentage also cannot uniquely determine a whole from a part. Change mode requires a strictly positive original value: change from zero has no finite percentage baseline, while negative baselines can have ambiguous everyday interpretations.\n\nOther modes support signed values and percentages above 100 within the numeric limits. For example, 150% of 20 is 30. A negative or unusually large percentage is a mathematical input, not evidence that it fits a particular financial, grading or measurement problem."
          },
          {
            "heading": "Precision and interpreting the result",
            "body": "Results use up to 12 significant digits, and unsupported or excessively large results are rejected. Ordinary percentage arithmetic does not apply currency-specific rounding. A displayed monetary-looking answer may therefore need rounding according to the actual billing or accounting context.\n\nDo not round intermediate percentage amounts unnecessarily. If the question involves a shop receipt, tax rounding, multiple identical items or bill splitting, use the corresponding specialized calculator and check its rounding convention. The Percentage Calculator does not infer those rules from the input numbers."
          },
          {
            "heading": "Frequently asked questions",
            "body": "What is 12.5% of 80?\nIt is 10, since 80 × 0.125 = 10.\n\nCan I calculate the final value after a reduction?\nYes. Choose Subtract a percentage rather than Percentage of a number.\n\nCan this find the original whole?\nYes. Supply the known part and its nonzero percentage.\n\nDoes this support percentage change?\nYes in the upgraded engine. It uses the original value as the denominator.\n\nCan change start from zero?\nNo. The percentage denominator would be zero.\n\nCan I enter a percentage above 100?\nYes in applicable modes; check the meaning in your situation.\n\nAre percentages the same as percentage points?\nNo. Percentage points subtract two rates; relative change divides that difference by the original rate."
          }
        ]
      },
      "required_features": [
        "whole",
        "change",
        "subtract"
      ]
    },
    {
      "slug": "grade-calculator",
      "engine": "grade",
      "title": "Grade Calculator",
      "before": {
        "sections": [
          {
            "heading": "How to use the grade calculator",
            "body": "Choose weighted average or final-exam target. Add a row for each assignment or category. Enter its percentage score and relative weight. Remove unused rows rather than leaving them blank.\n\nIn final-exam mode, enter the desired overall grade and the final exam’s share of the whole course. Coursework rows describe only the non-final portion. Results update as you type."
          },
          {
            "heading": "Formula and methodology",
            "body": "Weighted average = Σ(score × weight) ÷ Σ(weight).\n\nRequired final score = (target − coursework average × (1 − final share)) ÷ final share. Convert the final exam weight from a percentage to a decimal before using it in this formula.\n\nWeights are normalized by their sum. They can be percentage weights, point allocations or other relative weights, as long as the scores themselves are already percentages."
          },
          {
            "heading": "Example: coursework average",
            "body": "Scores of 80%, 90% and 85%, with weights 30, 30 and 40, give (80×30 + 90×30 + 85×40) ÷ 100 = 85%."
          },
          {
            "heading": "Example: final-exam target",
            "body": "With a coursework average of 85%, a final exam worth 40% and a target overall grade of 88%, the required final score is (88 − 85×0.6) ÷ 0.4 = 92.5%."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "Scores must be from 0 to 100; weights must be non-negative with a positive total. Up to 20 coursework rows are supported. A required final score above 100 is flagged as unattainable under a 100% cap. A raw required score below zero is displayed as 0% needed, with the raw value explained.\n\nThis calculator does not implement school-specific letter grades, dropped assignments, minimum-exam rules, extra credit or grade rounding. Check your syllabus."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Must weights total 100?\nNo. The calculator divides by their total.\n\nCan I enter points earned directly?\nConvert each score into a percentage first, or group total points correctly before calculation.\n\nWhy is my target impossible?\nThe remaining exam may contribute too little to reach it, even at 100%."
          }
        ]
      },
      "after": {
        "sections": [
          {
            "heading": "How to use the grade calculator",
            "body": "Choose weighted average or final-exam target. Add a row for each assignment or category. Enter its percentage score and relative weight. Remove unused rows rather than leaving them blank.\n\nIn final-exam mode, enter the desired overall grade and the final exam’s share of the whole course. Coursework rows describe only the non-final portion. Results update as you type."
          },
          {
            "heading": "Formula and methodology",
            "body": "Weighted average = Σ(score × weight) ÷ Σ(weight).\n\nRequired final score = (target − coursework average × (1 − final share)) ÷ final share. Convert the final exam weight from a percentage to a decimal before using it in this formula.\n\nWeights are normalized by their sum. They can be percentage weights, point allocations or other relative weights, as long as the scores themselves are already percentages."
          },
          {
            "heading": "Example: coursework average",
            "body": "Scores of 80%, 90% and 85%, with weights 30, 30 and 40, give (80×30 + 90×30 + 85×40) ÷ 100 = 85%."
          },
          {
            "heading": "Example: final-exam target",
            "body": "With a coursework average of 85%, a final exam worth 40% and a target overall grade of 88%, the required final score is (88 − 85×0.6) ÷ 0.4 = 92.5%."
          },
          {
            "heading": "Percentage scores and points are different inputs",
            "body": "A score of 18 out of 20 is 90%, while 45 out of 50 is also 90%. Enter the percentage score in each score field. The weight describes how much that item or category contributes relative to the other rows. A raw score of 18 entered as 18 would mean 18%, not eighteen points earned.\n\nFor a total-points course, one consistent method is to convert each assignment to a percentage and use its possible points as the relative weight. Do not also apply category weights unless the course actually uses them. Mixing total-points and category-weight methods can count the same importance twice."
          },
          {
            "heading": "Keep coursework separate from the final exam",
            "body": "In final-exam mode, the coursework rows describe only the non-final portion of the course. The calculator first normalizes those row weights, then assigns the resulting coursework average the remaining share after the final exam. Do not include a final-exam row in the coursework list and also supply a separate final-exam percentage.\n\nFor example, with an 80% coursework average, a final worth 20% and a target of 90%, the raw required score is (90 − 80 × 0.8)/0.2 = 130%. The tool flags the target as unattainable with a 100% final-exam cap. This does not account for extra credit or a teacher’s grading policy."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "Scores must be from 0 to 100; weights must be non-negative with a positive total. Up to 20 coursework rows are supported. A required final score above 100 is flagged as unattainable under a 100% cap. A raw required score below zero is displayed as 0% needed, with the raw value explained.\n\nThis calculator does not implement school-specific letter grades, dropped assignments, minimum-exam rules, extra credit or grade rounding. Check your syllabus."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Must weights total 100?\nNo. The calculator divides by their total.\n\nCan I enter points earned directly?\nConvert each score into a percentage first, or group total points correctly before calculation.\n\nWhy is my target impossible?\nThe remaining exam may contribute too little to reach it, even at 100%.\n\nCan I leave a zero-weight row?\nYes. It contributes nothing, but at least one row must have positive weight.\n\nShould I include the final in coursework rows?\nNo when using final-exam mode. Its share is entered separately.\n\nWhat does 0% needed mean?\nThe coursework contribution already reaches the mathematical target; other course requirements can still apply.\n\nWill this apply my school’s grade boundaries?\nNo. Check the syllabus for letter grades, rounding, extra credit and mandatory exam rules."
          }
        ]
      },
      "required_features": []
    },
    {
      "slug": "volume-calculator",
      "engine": "volume",
      "title": "Volume Calculator",
      "before": {
        "sections": [
          {
            "heading": "How to use the volume calculator",
            "body": "Choose a solid shape. Select one length unit for every input and enter the requested dimensions. The answer is expressed in cubic units. For circular shapes, enter the radius, which is half the diameter.\n\nThe displayed fields change with the selected shape. A box needs length, width and height; a cube needs one side; a sphere needs a radius; a cylinder or cone needs radius and perpendicular height."
          },
          {
            "heading": "Formulas and methodology",
            "body": "Box: V = length × width × height.\nCube: V = side³.\nCylinder: V = π × radius² × height.\nCone: V = π × radius² × height ÷ 3.\nSphere: V = 4 × π × radius³ ÷ 3.\n\nAll input lengths must already use the selected unit. Selecting a different unit changes the interpretation of the entered numbers; it does not automatically convert them."
          },
          {
            "heading": "Example: rectangular box",
            "body": "A box measuring 2 cm by 3 cm by 4 cm has volume 2×3×4 = 24 cm³. Cubic centimetres describe three-dimensional space; they are different from centimetres of length or square centimetres of area."
          },
          {
            "heading": "Example: cylinder",
            "body": "A cylinder with radius 2 cm and height 5 cm has volume π×2²×5 = 20π cm³, approximately 62.8318530718 cm³. If the diameter is 4 cm, the correct radius input is 2 cm."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "Dimensions must be greater than zero and no larger than one billion selected units. Results outside the supported numeric range are rejected. The engine uses JavaScript Math.PI and displays up to 12 significant digits.\n\nThe tool models ideal solid shapes. It does not subtract wall thickness, internal voids or openings, and does not add waste allowances. A hollow tube is not the same as a solid cylinder."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Can I mix centimetres and metres?\nConvert every input to the same unit before calculation.\n\nIs cylinder radius the same as diameter?\nNo. Radius is half the diameter.\n\nDoes selecting metres convert my centimetre inputs?\nNo. Convert the numbers yourself before changing the unit label."
          }
        ]
      },
      "after": {
        "sections": [
          {
            "heading": "How to use the volume calculator",
            "body": "Choose a solid shape. Select one length unit for every input and enter the requested dimensions. The answer is expressed in cubic units. For circular shapes, enter the radius, which is half the diameter.\n\nThe displayed fields change with the selected shape. A box needs length, width and height; a cube needs one side; a sphere needs a radius; a cylinder or cone needs radius and perpendicular height."
          },
          {
            "heading": "Formulas and methodology",
            "body": "Box: V = length × width × height.\nCube: V = side³.\nCylinder: V = π × radius² × height.\nCone: V = π × radius² × height ÷ 3.\nSphere: V = 4 × π × radius³ ÷ 3.\n\nAll input lengths must already use the selected unit. Selecting a different unit changes the interpretation of the entered numbers; it does not automatically convert them."
          },
          {
            "heading": "Example: rectangular box",
            "body": "A box measuring 2 cm by 3 cm by 4 cm has volume 2×3×4 = 24 cm³. Cubic centimetres describe three-dimensional space; they are different from centimetres of length or square centimetres of area."
          },
          {
            "heading": "Example: cylinder",
            "body": "A cylinder with radius 2 cm and height 5 cm has volume π×2²×5 = 20π cm³, approximately 62.8318530718 cm³. If the diameter is 4 cm, the correct radius input is 2 cm."
          },
          {
            "heading": "Cubic units and capacity conversions",
            "body": "A length conversion factor is cubed when converting volume. One metre equals 100 centimetres, so one cubic metre equals 100³ = 1,000,000 cubic centimetres. One litre equals 1,000 cubic centimetres, making one cubic metre equal to 1,000 litres.\n\nThe 24 cm³ box in the first example therefore occupies 0.024 litres, or 0.000024 m³. A length-unit selector labels every entered dimension; changing cm to m without changing the numbers describes a much larger object. Convert the dimensions first if you want to describe the same object using another unit."
          },
          {
            "heading": "Compare a cone, cylinder and sphere carefully",
            "body": "For equal radius and perpendicular height, a cone has one third of the cylinder’s volume. A cylinder with radius 3 and height 4 has volume 36π cubic units; the corresponding cone has volume 12π. The cone’s slant length cannot replace its perpendicular height.\n\nA sphere uses only its radius, not a height field. Doubling a sphere’s radius multiplies its volume by eight, because the radius is cubed. Doubling only the height of a cylinder doubles its volume; doubling only its radius multiplies volume by four. These checks help catch radius-versus-diameter and dimension-entry errors."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "Dimensions must be greater than zero and no larger than one billion selected units. Results outside the supported numeric range are rejected. The engine uses JavaScript Math.PI and displays up to 12 significant digits.\n\nThe tool models ideal solid shapes. It does not subtract wall thickness, internal voids or openings, and does not add waste allowances. A hollow tube is not the same as a solid cylinder."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Can I mix centimetres and metres?\nConvert every input to the same unit before calculation.\n\nIs cylinder radius the same as diameter?\nNo. Radius is half the diameter.\n\nDoes selecting metres convert my centimetre inputs?\nNo. Convert the numbers yourself before changing the unit label.\n\nIs a cone’s height its slanted side?\nNo. Use the perpendicular distance from the base plane to the apex.\n\nCan I estimate a hollow tube directly?\nNo. Subtract a matching inner cylindrical volume from the outer cylindrical volume separately.\n\nDoes volume equal usable container capacity?\nOnly if the entered dimensions describe the usable interior and the modeled shape fits it.\n\nDoes this include material waste?\nNo. Add a project-specific allowance separately when appropriate."
          }
        ]
      },
      "required_features": []
    },
    {
      "slug": "speed-distance-time-calculator",
      "engine": "speed-distance-time",
      "title": "Speed, Distance & Time Calculator",
      "before": {
        "sections": [
          {
            "heading": "How to use this calculator",
            "body": "Choose whether you need speed, distance or time. Enter the two known values and select their units. Use the unit selector for the missing quantity to choose the output unit.\n\nFor speed, enter distance and duration. For distance, enter speed and duration. For time, enter distance and speed. Results update automatically in your browser."
          },
          {
            "heading": "Formulas and methodology",
            "body": "Speed = distance ÷ time.\n\nDistance = speed × time.\n\nTime = distance ÷ speed.\n\nThe engine converts input quantities into metres, seconds and metres per second. It applies the selected formula, then converts the result to your chosen output unit. One international mile is 1609.344 metres and one foot is 0.3048 metres."
          },
          {
            "heading": "Example 1: Find average speed",
            "body": "A trip covers 120 kilometres in 2 hours. Speed = 120 ÷ 2 = 60 km/h. If the two hours include stops, this is the overall average speed including those stops, not the speed while moving."
          },
          {
            "heading": "Example 2: Find travel time",
            "body": "At a constant 50 km/h, a distance of 75 km takes 75 ÷ 50 = 1.5 hours, or 90 minutes. Choose Time, enter 75 km and 50 km/h, then select minutes for the output."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "Use non-negative finite values. Time must be greater than zero when finding speed; speed must be greater than zero when finding time. Division by zero is rejected. Very large converted values are rejected to avoid unreliable output. Results use up to 12 significant digits.\n\nThis tool does not include route planning, traffic predictions, acceleration, elevation or rest stops automatically. Include all elapsed time to calculate overall average speed. A decimal duration of 1.5 hours means 1 hour 30 minutes, not 1 hour 50 minutes."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Can I mix miles with minutes?\nYes. Select the appropriate unit for each input, then select mph or another unit for the result.\n\nWhy does the result change when I include stops?\nOverall average speed uses total distance divided by total elapsed time. Longer elapsed time gives a lower overall average.\n\nCan I calculate duration for a journey?\nYes, if you provide distance and an assumed constant or average speed. This is an arithmetic estimate, not a prediction of road conditions.\n\nDo I need a separate page for each mode?\nNo. The same tool switches between speed, distance and time."
          }
        ]
      },
      "after": {
        "sections": [
          {
            "heading": "How to use this calculator",
            "body": "Choose whether you need speed, distance or time. Enter the two known values and select their units. Use the unit selector for the missing quantity to choose the output unit.\n\nFor speed, enter distance and duration. For distance, enter speed and duration. For time, enter distance and speed. Results update automatically in your browser."
          },
          {
            "heading": "Formulas and methodology",
            "body": "Speed = distance ÷ time.\n\nDistance = speed × time.\n\nTime = distance ÷ speed.\n\nThe engine converts input quantities into metres, seconds and metres per second. It applies the selected formula, then converts the result to your chosen output unit. One international mile is 1609.344 metres and one foot is 0.3048 metres."
          },
          {
            "heading": "Example 1: Find average speed",
            "body": "A trip covers 120 kilometres in 2 hours. Speed = 120 ÷ 2 = 60 km/h. If the two hours include stops, this is the overall average speed including those stops, not the speed while moving."
          },
          {
            "heading": "Example 2: Find travel time",
            "body": "At a constant 50 km/h, a distance of 75 km takes 75 ÷ 50 = 1.5 hours, or 90 minutes. Choose Time, enter 75 km and 50 km/h, then select minutes for the output."
          },
          {
            "heading": "Average speed across multiple trip segments",
            "body": "For an overall average, divide the combined distance by the combined elapsed time. Do not normally average the segment speeds directly. A trip covering 60 km at 60 km/h takes one hour; the next 60 km at 30 km/h takes two hours. The combined average is 120/3 = 40 km/h, rather than the arithmetic mean of 45 km/h.\n\nIf you stop for another half hour, the same 120 km over 3.5 hours averages about 34.2857 km/h. Decide whether stops belong in your question and include them consistently in the time input. The tool cannot infer a moving-time total from the distance."
          },
          {
            "heading": "Decimal hours, pace and unit checks",
            "body": "Decimal time uses fractions of the selected unit. A result of 1.25 hours equals one hour and fifteen minutes, because 0.25 × 60 = 15. It does not mean one hour and twenty-five minutes. Convert the fractional part before reading a decimal duration as hours and minutes.\n\nSpeed and pace are reciprocal concepts: speed is distance per time, while pace is time per distance. A speed of 12 km/h corresponds to five minutes per kilometre. This calculator solves speed, distance or total duration; a dedicated Pace Calculator is more convenient for minutes-per-kilometre or minutes-per-mile pacing."
          },
          {
            "heading": "Accuracy and limitations",
            "body": "Use non-negative finite values. Time must be greater than zero when finding speed; speed must be greater than zero when finding time. Division by zero is rejected. Very large converted values are rejected to avoid unreliable output. Results use up to 12 significant digits.\n\nThis tool does not include route planning, traffic predictions, acceleration, elevation or rest stops automatically. Include all elapsed time to calculate overall average speed. A decimal duration of 1.5 hours means 1 hour 30 minutes, not 1 hour 50 minutes."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Can I mix miles with minutes?\nYes. Select the appropriate unit for each input, then select mph or another unit for the result.\n\nWhy does the result change when I include stops?\nOverall average speed uses total distance divided by total elapsed time. Longer elapsed time gives a lower overall average.\n\nCan I calculate duration for a journey?\nYes, if you provide distance and an assumed constant or average speed. This is an arithmetic estimate, not a prediction of road conditions.\n\nDo I need a separate page for each mode?\nNo. The same tool switches between speed, distance and time.\n\nShould I average two speeds directly?\nOnly when their time weights justify it. For an entire trip, use total distance divided by total time.\n\nDoes 1.5 hours mean 1 hour 50 minutes?\nNo. It means 1 hour 30 minutes.\n\nIs the result a route arrival prediction?\nNo. It is an arithmetic estimate from your entered distance and assumed speed."
          }
        ]
      },
      "required_features": []
    },
    {
      "slug": "discount-calculator",
      "engine": "discount",
      "title": "Discount Calculator",
      "before": {
        "sections": [
          {
            "heading": "How to use the Discount Calculator",
            "body": "Enter the original price of one item, then the first percentage discount. If the offer includes an additional percentage off the reduced price, enter it as the extra discount. For a single offer, leave extra discount at zero. Enter the number of identical units and choose a currency for formatting. The result shows the final total, the original total and how much you save. All units use the same original price and discounts. Shipping, sales tax, service charges and other fees are excluded. Use the sales tax calculator separately if needed."
          },
          {
            "heading": "Single discount formula",
            "body": "Discount amount = original price × discount percentage ÷ 100. Final price = original price − discount amount. For a 20% discount on $100, the saving is $20 and the final price is $80. A zero discount leaves the price unchanged. A 100% discount makes the modeled item price zero. The tool rounds the remaining price to the currency minor unit and defines savings as original price minus rounded final price, so displayed prices and savings reconcile."
          },
          {
            "heading": "Two discounts are sequential",
            "body": "An extra discount applies to the price after the first discount, rather than to the original price. A 20% discount followed by an extra 10% off $100 gives $80 after the first step and $72 after the second. The saving is $28, so the equivalent discount is 28%, not 30%. Before currency rounding, the combined discount percentage is 100 × [1 − (1 − first/100) × (1 − extra/100)]. The results also report the achieved percentage after rounding, which can differ slightly for small prices."
          },
          {
            "heading": "Quantity and rounding",
            "body": "This tool rounds each remaining unit price after each discount, then multiplies by the whole-unit quantity. It does not apply discounts to a combined basket subtotal. Retailers may use a different sequence, round only the final basket amount, or allocate a discount across different items. Consequently, their receipt can differ by minor units. USD, GBP, CAD, AUD, EUR and INR use two decimal places here; JPY uses whole yen. Enter original prices using that precision. A half minor-unit remaining price rounds upward. Discounts may contain fractional percentages."
          },
          {
            "heading": "Understanding total savings",
            "body": "Original total is original unit price times quantity. Final total is rounded final unit price times quantity. Total savings is the difference between those two totals. The chart splits the original total into the amount paid and the amount saved. A zero original price has no defined savings percentage because the percentage denominator is zero; the tool labels it unavailable. The entered discounts still appear in the calculation steps. A large percentage alone does not establish whether an offer is good value: the original price and any separate charges also matter."
          },
          {
            "heading": "Common questions",
            "body": "Can I add two discount percentages? No. Sequential discounts act on different price bases. Use the combined percentage shown here instead.\n\nCan I calculate buy-one-get-one offers? This tool models percentage discounts on identical units. It does not model bundles, free-item eligibility or mixed-price baskets.\n\nDoes selecting another currency convert the price? No. Currency controls the symbol and minor-unit precision. Re-enter amounts if using a different currency.\n\nWhy does my receipt differ? Check whether the shop discounts a basket rather than each unit, whether tax is included, and when the shop rounds.\n\nWhat inputs are supported? Original price up to one billion, quantity from one to one million whole units, and each discount from zero to 100%. Totals beyond safe minor-unit precision are rejected. The CSV contains the current inputs, steps and totals."
          }
        ]
      },
      "after": {
        "sections": [
          {
            "heading": "How to use the Discount Calculator",
            "body": "Enter the original price of one item, then the first percentage discount. If the offer includes an additional percentage off the reduced price, enter it as the extra discount. For a single offer, leave extra discount at zero. Enter the number of identical units and choose a currency for formatting. The result shows the final total, the original total and how much you save. All units use the same original price and discounts. Shipping, sales tax, service charges and other fees are excluded. Use the sales tax calculator separately if needed."
          },
          {
            "heading": "Discount formulas",
            "body": "Final unit price before rounding = price × (1 − first/100) × (1 − extra/100).\n\nDiscount amount = original price × discount percentage ÷ 100. Final price = original price − discount amount. For a 20% discount on $100, the saving is $20 and the final price is $80. A zero discount leaves the price unchanged. A 100% discount makes the modeled item price zero. The tool rounds the remaining price to the currency minor unit and defines savings as original price minus rounded final price, so displayed prices and savings reconcile."
          },
          {
            "heading": "Two discounts are sequential",
            "body": "An extra discount applies to the price after the first discount, rather than to the original price. A 20% discount followed by an extra 10% off $100 gives $80 after the first step and $72 after the second. The saving is $28, so the equivalent discount is 28%, not 30%. Before currency rounding, the combined discount percentage is 100 × [1 − (1 − first/100) × (1 − extra/100)]. The results also report the achieved percentage after rounding, which can differ slightly for small prices."
          },
          {
            "heading": "Quantity and rounding",
            "body": "This tool rounds each remaining unit price after each discount, then multiplies by the whole-unit quantity. It does not apply discounts to a combined basket subtotal. Retailers may use a different sequence, round only the final basket amount, or allocate a discount across different items. Consequently, their receipt can differ by minor units. USD, GBP, CAD, AUD, EUR and INR use two decimal places here; JPY uses whole yen. Enter original prices using that precision. A half minor-unit remaining price rounds upward. Discounts may contain fractional percentages."
          },
          {
            "heading": "Worked example: rounding a small discounted price",
            "body": "Suppose a unit costs $0.05 and has two successive 50% discounts. The first remaining price is $0.025, rounded upward to $0.03. The second remaining price is $0.015, rounded upward to $0.02. With three identical units, the final total is $0.06.\n\nThe original total was $0.15, so savings are $0.09 and the achieved discount is 60%. The combined percentage before rounding is 75%. Both figures are useful: one describes the mathematical rate combination, while the other describes the actual minor-unit prices under this calculator’s rounding sequence."
          },
          {
            "heading": "Understanding total savings",
            "body": "Original total is original unit price times quantity. Final total is rounded final unit price times quantity. Total savings is the difference between those two totals. The chart splits the original total into the amount paid and the amount saved. A zero original price has no defined savings percentage because the percentage denominator is zero; the tool labels it unavailable. The entered discounts still appear in the calculation steps. A large percentage alone does not establish whether an offer is good value: the original price and any separate charges also matter."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Can I add two discount percentages?\nNo. Sequential discounts act on different price bases. Use the combined percentage shown here instead.\n\nCan I calculate buy-one-get-one offers?\nThis tool models percentage discounts on identical units. It does not model bundles, free-item eligibility or mixed-price baskets.\n\nDoes selecting another currency convert the price?\nNo. Currency controls the symbol and minor-unit precision. Re-enter amounts if using a different currency.\n\nWhy does my receipt differ?\nCheck whether the shop discounts a basket rather than each unit, whether tax is included, and when the shop rounds.\n\nWhat inputs are supported?\nOriginal price up to one billion, quantity from one to one million whole units, and each discount from zero to 100%. Totals beyond safe minor-unit precision are rejected. The CSV contains the current inputs, steps and totals.\n\nWhy is the achieved discount different from the combined rate?\nUnit-price rounding can change the achieved saving, especially on very small prices.\n\nDo the discounts apply before multiplying quantity?\nYes. Each discounted unit price is rounded at each step, then multiplied by quantity."
          }
        ]
      },
      "required_features": []
    },
    {
      "slug": "tip-calculator",
      "engine": "tip",
      "title": "Tip Calculator",
      "before": {
        "sections": [
          {
            "heading": "How to use this Tip Calculator",
            "body": "Enter the bill before tax and before tip. If tax has already been calculated on your receipt, enter that tax amount separately. Select whether to calculate the tip on the bill before tax or on the bill including tax. Enter a percentage and the number of people sharing equally. The result gives the tip, the total amount to pay and the exact payment groups needed when the total cannot be divided evenly into currency minor units."
          },
          {
            "heading": "Tip and total formulas",
            "body": "Tip basis is either the original bill or the bill plus tax, according to your selection. Tip = selected basis × tip percentage ÷ 100. Total = bill + entered tax + rounded tip. For a $100 bill, $8 tax and 15% tip before tax, the tip is $15 and the total is $123. Splitting between two people gives $61.50 each. Selecting tip after tax makes the basis $108, the tip $16.20 and the total $124.20. The selected percentage is your input, not a recommendation."
          },
          {
            "heading": "How exact bill splitting works",
            "body": "The calculator works in cents for two-decimal currencies and whole yen for JPY. It divides the total minor units by the number of people. Everyone pays the lower whole-minor-unit share, and the remaining minor units are distributed one each to the indicated number of people. This prevents the split payments from exceeding or falling short of the bill. For example, $100 divided among three people becomes one payment of $33.34 and two payments of $33.33. These payment groups have equal shares to the extent permitted by the currency precision."
          },
          {
            "heading": "Tax and service charges",
            "body": "Tax is entered as an amount, not as a tax rate. The calculator does not determine which tax rules apply at a restaurant or location. If your receipt shows only a tax-inclusive amount, subtract the separately stated tax to obtain the bill-before-tax input. Do not enter the tax-inclusive receipt total as the bill and then add the same tax again. Automatic gratuities, service fees, delivery charges, discounts and other charges are not added automatically. Review the receipt and choose an appropriate bill amount and tip basis for your calculation. An automatic service charge does not change these inputs on its own."
          },
          {
            "heading": "Rounding and currencies",
            "body": "The tip amount rounds once to the nearest currency minor unit, with half units rounding upward. The rounded tip is then added to the bill and tax, and that total is split. The calculator does not round every individual tip separately. Currency selection changes formatting and precision only; it does not convert money or infer customary tipping behavior. Original bill and tax amounts must have at most two decimal places for USD, GBP, CAD, AUD, EUR and INR, or whole yen for JPY. The percentage can contain fractional values."
          },
          {
            "heading": "Questions about tip and bill splitting",
            "body": "Can I split different orders? This is an equal split calculator. It does not allocate separate dishes or assign different percentages to different people.\n\nWhat if the bill is zero? A zero bill and zero tax produce a zero tip and total. If tax is nonzero, it remains payable; an after-tax tip uses that entered amount as part of the basis.\n\nCan I leave no tip? Yes. Enter zero percent. A 100% tip is also supported for mathematical scenarios.\n\nWhy do some people pay one cent more? The total has a remainder after division. Assigning one extra minor unit to that many people keeps the combined payments exact. The tool does not choose who pays more.\n\nDoes the tool recommend tipping rules? No. You supply the percentage and choose the basis.\n\nWhat does CSV export contain? The entered bill, tax, tip rate and basis, the final total, number of people and each payment group. A higher payment is marked unnecessary if there is no remainder. Inputs support bill and tax up to one billion each and one to ten thousand people."
          }
        ]
      },
      "after": {
        "sections": [
          {
            "heading": "How to use this Tip Calculator",
            "body": "Enter the bill before tax and before tip. If tax has already been calculated on your receipt, enter that tax amount separately. Select whether to calculate the tip on the bill before tax or on the bill including tax. Enter a percentage and the number of people sharing equally. The result gives the tip, the total amount to pay and the exact payment groups needed when the total cannot be divided evenly into currency minor units."
          },
          {
            "heading": "Tip and total formulas",
            "body": "Tip = selected basis × rate/100. Total = bill + tax + rounded tip.\n\nTip basis is either the original bill or the bill plus tax, according to your selection. Tip = selected basis × tip percentage ÷ 100. Total = bill + entered tax + rounded tip. For a $100 bill, $8 tax and 15% tip before tax, the tip is $15 and the total is $123. Splitting between two people gives $61.50 each. Selecting tip after tax makes the basis $108, the tip $16.20 and the total $124.20. The selected percentage is your input, not a recommendation."
          },
          {
            "heading": "How exact bill splitting works",
            "body": "The calculator works in cents for two-decimal currencies and whole yen for JPY. It divides the total minor units by the number of people. Everyone pays the lower whole-minor-unit share, and the remaining minor units are distributed one each to the indicated number of people. This prevents the split payments from exceeding or falling short of the bill. For example, $100 divided among three people becomes one payment of $33.34 and two payments of $33.33. These payment groups have equal shares to the extent permitted by the currency precision."
          },
          {
            "heading": "Tax and service charges",
            "body": "Tax is entered as an amount, not as a tax rate. The calculator does not determine which tax rules apply at a restaurant or location. If your receipt shows only a tax-inclusive amount, subtract the separately stated tax to obtain the bill-before-tax input. Do not enter the tax-inclusive receipt total as the bill and then add the same tax again. Automatic gratuities, service fees, delivery charges, discounts and other charges are not added automatically. Review the receipt and choose an appropriate bill amount and tip basis for your calculation. An automatic service charge does not change these inputs on its own."
          },
          {
            "heading": "Worked example: a three-person split with a remainder",
            "body": "A bill of $100 with no entered tax and no tip gives a $100 total. Dividing 10,000 cents among three people gives 3,333 cents each with one cent left. One person pays $33.34 and two people pay $33.33; the payments sum to exactly $100.\n\nRounding every share independently to $33.33 would leave the bill one cent short. The calculator therefore reports payment groups, rather than pretending every person can pay exactly one third of a cent. Choose who pays the higher share yourself; the tool does not assign people to groups."
          },
          {
            "heading": "Rounding and currencies",
            "body": "The tip amount rounds once to the nearest currency minor unit, with half units rounding upward. The rounded tip is then added to the bill and tax, and that total is split. The calculator does not round every individual tip separately. Currency selection changes formatting and precision only; it does not convert money or infer customary tipping behavior. Original bill and tax amounts must have at most two decimal places for USD, GBP, CAD, AUD, EUR and INR, or whole yen for JPY. The percentage can contain fractional values."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Can I split different orders?\nThis is an equal split calculator. It does not allocate separate dishes or assign different percentages to different people.\n\nWhat if the bill is zero?\nA zero bill and zero tax produce a zero tip and total. If tax is nonzero, it remains payable; an after-tax tip uses that entered amount as part of the basis.\n\nCan I leave no tip?\nYes. Enter zero percent. A 100% tip is also supported for mathematical scenarios.\n\nWhy do some people pay one cent more?\nThe total has a remainder after division. Assigning one extra minor unit to that many people keeps the combined payments exact. The tool does not choose who pays more.\n\nDoes the tool recommend tipping rules?\nNo. You supply the percentage and choose the basis.\n\nWhat does CSV export contain?\nThe entered bill, tax, tip rate and basis, the final total, number of people and each payment group. A higher payment is marked unnecessary if there is no remainder. Inputs support bill and tax up to one billion each and one to ten thousand people.\n\nShould I enter tax as 8 for an 8% rate?\nNo. Enter the already calculated tax amount in the currency of the bill."
          }
        ]
      },
      "required_features": []
    },
    {
      "slug": "slope-calculator",
      "engine": "slope",
      "title": "Slope Calculator",
      "before": {
        "sections": [
          {
            "heading": "How to use the slope calculator",
            "body": "Enter x and y coordinates for the first point, then the second point. Negative and decimal coordinates are supported. The two points must be distinct. Results include a slope, line equation and inclination from the positive x-axis."
          },
          {
            "heading": "Formula and methodology",
            "body": "Slope m = (y₂ − y₁) ÷ (x₂ − x₁).\n\nFor a nonvertical line, the intercept is b = y₁ − m×x₁ and the equation is y = m×x + b. For a vertical line, x₂ − x₁ is zero, so its slope is undefined and its equation is x = x₁.\n\nInclination is reported from 0° inclusive to 180° exclusive. For negative slopes, 180° is added to the negative inverse-tangent angle to use this convention."
          },
          {
            "heading": "Example: a rising line",
            "body": "For (1,2) and (3,6), the change in y is 4 and the change in x is 2. The slope is 4 ÷ 2 = 2. The intercept is 2 − 2×1 = 0, giving y = 2x."
          },
          {
            "heading": "Accuracy and special cases",
            "body": "Identical points do not identify a unique line and are rejected. A horizontal line has slope zero. A vertical line has undefined slope, not zero. Coordinates must be within ±1 trillion; output outside the supported numeric range is rejected. Displayed values use up to 12 significant digits.\n\nThis is an ideal coordinate-geometry calculation, not a surveying or road-gradient certification tool. Axes are assumed to use compatible scaling."
          },
          {
            "heading": "Frequently asked questions",
            "body": "Does reversing the points change the slope?\nNo. Both differences change sign, so their quotient stays the same.\n\nIs a vertical slope infinity?\nThe slope is undefined because the calculation divides by zero.\n\nWhy is the inclination of a negative slope above 90°?\nThe tool uses a line-inclination convention between 0° and 180°, rather than a signed tilt."
          }
        ]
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
        ]
      },
      "required_features": []
    }
  ]
}
JSON, true, 512, JSON_THROW_ON_ERROR);
