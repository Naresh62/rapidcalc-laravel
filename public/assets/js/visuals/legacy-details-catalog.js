export const catalog={
  "percentage": {
    "title": "Percentage",
    "intro": "Choose the percentage question and use the correct whole or original value.",
    "method": "Percent means per hundred; the selected mode determines which value is the denominator."
  },
  "speed-distance-time": {
    "title": "Speed, Distance & Time",
    "intro": "Convert the selected distance, duration and speed units before solving.",
    "method": "Speed = distance/time; distance = speed × time; time = distance/speed. Stops count only when included in the entered duration."
  },
  "date-difference": {
    "title": "Date Difference",
    "intro": "Interpret the selected start/end dates using the chosen endpoint rule.",
    "method": "Count calendar-day boundaries, then apply the end-date inclusion option. Calendar years/months are not fixed 365/30-day divisions."
  },
  "area": {
    "title": "Area",
    "intro": "Choose the shape and use its required dimensions in one consistent length unit.",
    "method": "Area is expressed in the square of the selected length unit."
  },
  "volume": {
    "title": "Volume",
    "intro": "Choose the solid and use dimensions in one consistent length unit.",
    "method": "Volume is expressed in cubic units. Convert a radius/diameter correctly and use perpendicular height."
  },
  "perimeter": {
    "title": "Perimeter",
    "intro": "Choose the shape and identify its boundary lengths.",
    "method": "Perimeter adds boundary lengths; circumference uses a circular radius or diameter. All dimensions use the selected length unit."
  },
  "pythagorean": {
    "title": "Pythagorean Theorem",
    "intro": "Identify the hypotenuse c and the selected missing side of a right triangle.",
    "method": "c² = a² + b². For a leg, subtract the other leg’s square from c² before taking the square root."
  },
  "compound": {
    "title": "Compound Interest",
    "intro": "Use the selected compounding and contribution frequencies and contribution timing.",
    "method": "Without deposits and with periodic compounding: FV = P(1 + r/m)^(m × years). Contributions follow their selected timing; the calculator applies each modeled contribution."
  },
  "loan": {
    "title": "Loan",
    "intro": "Convert the annual rate into a monthly rate and the loan term into monthly payments.",
    "method": "For r > 0: payment = P × r / [1 − (1 + r)^(-n)]. At zero interest, payment = P/n. The schedule applies currency rounding and extra principal."
  },
  "mortgage": {
    "title": "Mortgage",
    "intro": "Derive the financed principal from the home price and down payment.",
    "method": "Amortize the principal using the monthly loan rate, then add the entered monthly tax, insurance, HOA and mortgage-insurance costs."
  },
  "sip-growth": {
    "title": "SIP",
    "intro": "Convert the entered return using the selected rate convention and apply each monthly contribution at its selected timing.",
    "method": "Track monthly growth and contributions over the chosen term; apply any entered annual contribution increase and inflation scenario."
  },
  "retirement-growth": {
    "title": "Retirement",
    "intro": "Separate accumulation before retirement from withdrawals after retirement.",
    "method": "Project the saving phase, model inflation-adjusted retirement spending and withdrawals, then compare the projected fund with the modeled target."
  },
  "auto-loan": {
    "title": "Auto Loan",
    "intro": "Combine vehicle price, down payment, trade-in credit, trade-in payoff, rebates, entered taxes and financed costs.",
    "method": "Use the resulting financed principal for monthly amortization; extra principal changes interest and payoff timing. Selected tax treatment is a scenario input."
  },
  "loan-payoff": {
    "title": "Loan Payoff",
    "intro": "Start from the current principal and compare the modeled repayment scenarios.",
    "method": "Monthly interest is applied to the opening balance; the payment covers interest first and the remainder reduces principal. Extra payments can shorten the schedule."
  },
  "savings-goal": {
    "title": "Savings Goal",
    "intro": "Compare the goal-date target with growth of the current balance and planned contributions.",
    "method": "Solve for the monthly saving needed under the selected rate/timing assumptions; the engine reports feasibility and the corresponding projection."
  },
  "time": {
    "title": "Time",
    "intro": "Convert each duration to seconds; multiplication/division use a unitless second value.",
    "method": "Add/subtract converted durations or apply the selected factor, then round once to the selected second/millisecond precision. A duration day is exactly 24 hours."
  },
  "grade": {
    "title": "Grade",
    "intro": "Normalize coursework weights and keep final-exam weighting separate when solving an exam target.",
    "method": "Weighted average = Σ(score × weight)/Σ(weight). Required final = [target − average × (1 − final share)]/final share. School-specific grade rules are not inferred."
  },
  "credit-card-payoff": {
    "title": "Credit Card Payoff",
    "intro": "Compare the fixed-payment scenario with the modeled minimum-payment policy.",
    "method": "Apply periodic interest to the balance, subtract the modeled payment and repeat until payoff or the model limit. An insufficient payment cannot amortize the balance."
  },
  "rent-vs-buy": {
    "title": "Rent vs Buy",
    "intro": "Model renting and buying over the same horizon with the entered costs and growth assumptions.",
    "method": "Compare the modeled end-of-horizon financial positions, including investment opportunity costs and home sale/equity assumptions. This is a scenario, not a housing-price forecast."
  },
  "age": {
    "title": "Age",
    "intro": "Validate the birth/as-of dates and selected leap-day anniversary policy.",
    "method": "Count anchored whole calendar years/months, then remaining days. Whole-day totals and decimal years use their separately stated calendar conventions."
  },
  "cagr": {
    "title": "CAGR",
    "intro": "Use positive starting/ending values and the selected modeled duration.",
    "method": "CAGR = [(ending/starting)^(1/years) − 1] × 100. Reverse modes rearrange the same compound-growth relationship; cash contributions are not included."
  },
  "roi": {
    "title": "ROI",
    "intro": "Separate the initial investment, additional costs, distributions and ending proceeds.",
    "method": "Net profit = proceeds + distributions − total cost. ROI = net profit/total cost × 100; any annualized comparison uses its separately stated holding-period assumptions."
  },
  "break-even": {
    "title": "Break-Even",
    "intro": "Identify fixed costs, unit variable cost and the selected selling-price/target-profit scenario.",
    "method": "Unit contribution = price − variable cost. Break-even units = fixed costs/unit contribution. For a target price, allocate fixed costs and target profit across the entered quantity."
  },
  "profit-margin": {
    "title": "Profit Margin",
    "intro": "Use selling price as the denominator for margin and cost as the denominator for markup.",
    "method": "Gross profit = selling price − cost. Margin = profit/price × 100. Markup = profit/cost × 100. Target modes rearrange the selected relationship."
  },
  "sales-tax": {
    "title": "Sales Tax",
    "intro": "Identify whether the entered amount excludes or includes tax and choose the matching mode.",
    "method": "Add tax: gross = net × (1 + rate/100). Remove tax: net = gross/(1 + rate/100). Finding the rate compares the entered net and gross amounts."
  },
  "simple-interest": {
    "title": "Simple Interest",
    "intro": "Convert the selected time unit into the modeled number of years.",
    "method": "Simple interest I = P × (annual rate/100) × years. Principal, rate and time modes rearrange this equation; accrued interest is not compounded."
  },
  "inflation": {
    "title": "Inflation",
    "intro": "Distinguish a future-price estimate from the purchasing power of fixed future cash.",
    "method": "Future cost = present cost × (1 + inflation)^years. Present purchasing power divides future cash by that factor. Implied-rate mode solves the compound price-change relationship."
  },
  "apy": {
    "title": "APY",
    "intro": "Use the selected compounding frequency and distinguish nominal annual rate from effective annual yield.",
    "method": "APY = [(1 + nominal/m)^m − 1] × 100. Nominal reverse mode solves the same relationship; percentage inputs are converted to decimal rates."
  },
  "payback-period": {
    "title": "Payback Period",
    "intro": "Accumulate the entered period cash flows against the initial outflow.",
    "method": "Simple payback uses undiscounted cash flows; discounted payback first discounts each flow using the selected timing/rate convention. Interpolation and any unrecovered balance follow the calculator."
  },
  "npv": {
    "title": "NPV",
    "intro": "Put the initial investment at time zero and subsequent cash flows at their modeled period endpoints.",
    "method": "NPV = −initial outflow + Σ[period cash flow/(1 + annual discount rate)^(elapsed years)]. Timing and rate conversion use the selected frequency."
  },
  "irr": {
    "title": "IRR & MIRR",
    "intro": "Read the cash-flow timing and sign-change checks before interpreting a return.",
    "method": "IRR seeks a discount rate with zero NPV. MIRR discounts outflows at the finance rate and grows inflows at the reinvestment rate. Multiple sign changes can prevent a uniquely assessed IRR."
  },
  "salary": {
    "title": "Salary to Hourly",
    "intro": "Annualize the entered gross pay using paid work hours, paid days and paid weeks.",
    "method": "Annual paid hours = hours per week × paid weeks per year. Hourly equivalent = annual gross pay/annual paid hours; other period equivalents use the same entered schedule."
  }
};
