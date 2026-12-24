// Developer-approved modules only; no executable formulas or remote script URLs from admin data.
const loaders={
'rentalcashflow':()=>import('./engines/rentalcashflow.js'),
'capratevalue':()=>import('./engines/capratevalue.js'),
'houseflipprofit':()=>import('./engines/houseflipprofit.js'),
'cartradeinequity':()=>import('./engines/cartradeinequity.js'),
'vehicleleasebuy':()=>import('./engines/vehicleleasebuy.js'),
'stocksplit':()=>import('./engines/stocksplit.js'),
'taxequivalentyield':()=>import('./engines/taxequivalentyield.js'),
'mortgageoffset':()=>import('./engines/mortgageoffset.js'),
'tradecreditdiscount':()=>import('./engines/tradecreditdiscount.js'),
'rentsplitroomsize':()=>import('./engines/rentsplitroomsize.js'),
'restaurantfoodcost':()=>import('./engines/restaurantfoodcost.js'),
'hotelrevpar':()=>import('./engines/hotelrevpar.js'),
'restauranttables':()=>import('./engines/restauranttables.js'),
'subscriptionproration':()=>import('./engines/subscriptionproration.js'),
'receivableaging':()=>import('./engines/receivableaging.js'),
'oee':()=>import('./engines/oee.js'),
'takt':()=>import('./engines/takt.js'),
'defectppm':()=>import('./engines/defectppm.js'),
'aitokencost':()=>import('./engines/aitokencost.js'),
'cloudstoragecost':()=>import('./engines/cloudstoragecost.js'),
'websitebandwidth':()=>import('./engines/websitebandwidth.js'),
'videowatchtime':()=>import('./engines/videowatchtime.js'),
'rawimagesize':()=>import('./engines/rawimagesize.js'),
'backupstorage':()=>import('./engines/backupstorage.js'),
'gpa':()=>import('./engines/gpa.js'),
'surveysamplesize':()=>import('./engines/surveysamplesize.js'),
'abtestuplift':()=>import('./engines/abtestuplift.js'),
'surveyresponse':()=>import('./engines/surveyresponse.js'),
'scaledrawing':()=>import('./engines/scaledrawing.js'),
'tiresize':()=>import('./engines/tiresize.js'),
'wheeloffset':()=>import('./engines/wheeloffset.js'),
'enginedisplacement':()=>import('./engines/enginedisplacement.js'),
'vehiclerpm':()=>import('./engines/vehiclerpm.js'),
'fencepickets':()=>import('./engines/fencepickets.js'),
'postholeconcrete':()=>import('./engines/postholeconcrete.js'),
'boardbatten':()=>import('./engines/boardbatten.js'),
'baseballera':()=>import('./engines/baseballera.js'),
'baseballwhip':()=>import('./engines/baseballwhip.js'),
'basketballts':()=>import('./engines/basketballts.js'),
'cricketrequiredrr':()=>import('./engines/cricketrequiredrr.js'),
'monthlyrecurringrevenue':()=>import('./engines/monthlyrecurringrevenue.js'),
'netrevenueretention':()=>import('./engines/netrevenueretention.js'),
'cacpayback':()=>import('./engines/cacpayback.js'),
'arpu':()=>import('./engines/arpu.js'),
'weightedpipeline':()=>import('./engines/weightedpipeline.js'),
'salesquota':()=>import('./engines/salesquota.js'),
'landedcost':()=>import('./engines/landedcost.js'),
'sellthrough':()=>import('./engines/sellthrough.js'),
'inventoryshrinkage':()=>import('./engines/inventoryshrinkage.js'),
'eoq':()=>import('./engines/eoq.js'),
'stockcoverage':()=>import('./engines/stockcoverage.js'),
'productreturnrate':()=>import('./engines/productreturnrate.js'),
'manufacturingyield':()=>import('./engines/manufacturingyield.js'),
'absenteeismrate':()=>import('./engines/absenteeismrate.js'),
'emailengagement':()=>import('./engines/emailengagement.js'),
'podcastadrevenue':()=>import('./engines/podcastadrevenue.js'),
'affiliateearnings':()=>import('./engines/affiliateearnings.js'),
'socialengagement':()=>import('./engines/socialengagement.js'),
'advertisingfrequency':()=>import('./engines/advertisingfrequency.js'),
'moveincost':()=>import('./engines/moveincost.js'),
'rentpersquarefoot':()=>import('./engines/rentpersquarefoot.js'),
'discounttax':()=>import('./engines/discounttax.js'),
'materialwastecost':()=>import('./engines/materialwastecost.js'),
'tieredelectricitybill':()=>import('./engines/tieredelectricitybill.js'),
'heatpumpcost':()=>import('./engines/heatpumpcost.js'),
'applianceenergycomparison':()=>import('./engines/applianceenergycomparison.js'),
'waterbill':()=>import('./engines/waterbill.js'),
'roadtripcost':()=>import('./engines/roadtripcost.js'),
'commutecost':()=>import('./engines/commutecost.js'),
'travelbudget':()=>import('./engines/travelbudget.js'),
'luggageallowance':()=>import('./engines/luggageallowance.js'),
'parkingcost':()=>import('./engines/parkingcost.js'),
'mobileplancost':()=>import('./engines/mobileplancost.js'),
'pixeldensity':()=>import('./engines/pixeldensity.js'),
'imageresize':()=>import('./engines/imageresize.js'),
'audiofilesize':()=>import('./engines/audiofilesize.js'),
'timelapsemovie':()=>import('./engines/timelapsemovie.js'),
'printfilamentcost':()=>import('./engines/printfilamentcost.js'),
'paperweight':()=>import('./engines/paperweight.js'),
'rolllength':()=>import('./engines/rolllength.js'),
'pondliner':()=>import('./engines/pondliner.js'),
'grassseed':()=>import('./engines/grassseed.js'),
'lawnmowingtime':()=>import('./engines/lawnmowingtime.js'),
'roofsurfacearea':()=>import('./engines/roofsurfacearea.js'),
'trenchbackfill':()=>import('./engines/trenchbackfill.js'),
'poolturnovertime':()=>import('./engines/poolturnovertime.js'),
'aquariumwaterchange':()=>import('./engines/aquariumwaterchange.js'),
'cartonpacking':()=>import('./engines/cartonpacking.js'),
'airchanges':()=>import('./engines/airchanges.js'),
'waterheatingenergy':()=>import('./engines/waterheatingenergy.js'),
'refinancebreakeven':()=>import('./engines/refinancebreakeven.js'),
'mortgageclosingcost':()=>import('./engines/mortgageclosingcost.js'),
'propertytax':()=>import('./engines/propertytax.js'),
'proratedrent':()=>import('./engines/proratedrent.js'),
'monthlybudget':()=>import('./engines/monthlybudget.js'),
'realreturn':()=>import('./engines/realreturn.js'),
'investmentfeeimpact':()=>import('./engines/investmentfeeimpact.js'),
'averagestockprice':()=>import('./engines/averagestockprice.js'),
'stockprofit':()=>import('./engines/stockprofit.js'),
'dividendincome':()=>import('./engines/dividendincome.js'),
'pricetosales':()=>import('./engines/pricetosales.js'),
'effectiveannualrate':()=>import('./engines/effectiveannualrate.js'),
'simplecompoundcomparison':()=>import('./engines/simplecompoundcomparison.js'),
'loanpaymentbreakdown':()=>import('./engines/loanpaymentbreakdown.js'),
'debtpayoffprogress':()=>import('./engines/debtpayoffprogress.js'),
'cashrunway':()=>import('./engines/cashrunway.js'),
'monthlycashflow':()=>import('./engines/monthlycashflow.js'),
'ebitdamargin':()=>import('./engines/ebitdamargin.js'),
'revenueperemployee':()=>import('./engines/revenueperemployee.js'),
'salesgrowth':()=>import('./engines/salesgrowth.js'),
'profitperorder':()=>import('./engines/profitperorder.js'),
'adsenserevenue':()=>import('./engines/adsenserevenue.js'),
'pagerpm':()=>import('./engines/pagerpm.js'),
'cartabandonment':()=>import('./engines/cartabandonment.js'),
'inventoryfillrate':()=>import('./engines/inventoryfillrate.js'),
'inventorydays':()=>import('./engines/inventorydays.js'),
'safetystock':()=>import('./engines/safetystock.js'),
'freelancehourlyrate':()=>import('./engines/freelancehourlyrate.js'),
'projectcostestimate':()=>import('./engines/projectcostestimate.js'),
'pricepersquarefoot':()=>import('./engines/pricepersquarefoot.js'),
'graveldrivewaycost':()=>import('./engines/graveldrivewaycost.js'),
'drivewaysealcoat':()=>import('./engines/drivewaysealcoat.js'),
'gutterlength':()=>import('./engines/gutterlength.js'),
'deckstain':()=>import('./engines/deckstain.js'),
'cabinethardware':()=>import('./engines/cabinethardware.js'),
'siding':()=>import('./engines/siding.js'),
'plywoodsheet':()=>import('./engines/plywoodsheet.js'),
'landscapefabric':()=>import('./engines/landscapefabric.js'),
'palletlayers':()=>import('./engines/palletlayers.js'),
'staircarpet':()=>import('./engines/staircarpet.js'),
'laundrycost':()=>import('./engines/laundrycost.js'),
'showerwaterusage':()=>import('./engines/showerwaterusage.js'),
'solarpayback':()=>import('./engines/solarpayback.js'),
'solaroutput':()=>import('./engines/solaroutput.js'),
'batteryruntime':()=>import('./engines/batteryruntime.js'),
'powerbankcharge':()=>import('./engines/powerbankcharge.js'),
'internetdatausage':()=>import('./engines/internetdatausage.js'),
'videofilesize':()=>import('./engines/videofilesize.js'),
'finalgradeneeded':()=>import('./engines/finalgradeneeded.js'),
'fueltankrange':()=>import('./engines/fueltankrange.js'),
'rentaffordability':()=>import('./engines/rentaffordability.js'),
'homeequity':()=>import('./engines/homeequity.js'),
'mortgagepointsbreakeven':()=>import('./engines/mortgagepointsbreakeven.js'),
'mortgageescrow':()=>import('./engines/mortgageescrow.js'),
'interestonlypayment':()=>import('./engines/interestonlypayment.js'),
'loanoriginationfee':()=>import('./engines/loanoriginationfee.js'),
'creditutilization':()=>import('./engines/creditutilization.js'),
'creditcardinterest':()=>import('./engines/creditcardinterest.js'),
'rentincrease':()=>import('./engines/rentincrease.js'),
'grossrentmultiplier':()=>import('./engines/grossrentmultiplier.js'),
'roas':()=>import('./engines/roas.js'),
'cpm':()=>import('./engines/cpm.js'),
'cpc':()=>import('./engines/cpc.js'),
'ctr':()=>import('./engines/ctr.js'),
'costperlead':()=>import('./engines/costperlead.js'),
'customeracquisitioncost':()=>import('./engines/customeracquisitioncost.js'),
'averageordervalue':()=>import('./engines/averageordervalue.js'),
'conversionrate':()=>import('./engines/conversionrate.js'),
'customerlifetimevalue':()=>import('./engines/customerlifetimevalue.js'),
'customerschurn':()=>import('./engines/customerschurn.js'),
'employeeturnover':()=>import('./engines/employeeturnover.js'),
'billableutilization':()=>import('./engines/billableutilization.js'),
'laborcost':()=>import('./engines/laborcost.js'),
'reorderpoint':()=>import('./engines/reorderpoint.js'),
'paymentprocessingfee':()=>import('./engines/paymentprocessingfee.js'),
'breakevenroas':()=>import('./engines/breakevenroas.js'),
'wallstudcount':()=>import('./engines/wallstudcount.js'),
'drywallscrew':()=>import('./engines/drywallscrew.js'),
'jointcompound':()=>import('./engines/jointcompound.js'),
'baseboard':()=>import('./engines/baseboard.js'),
'roofshingles':()=>import('./engines/roofshingles.js'),
'roofunderlayment':()=>import('./engines/roofunderlayment.js'),
'deckjoistcount':()=>import('./engines/deckjoistcount.js'),
'retainingwallblocks':()=>import('./engines/retainingwallblocks.js'),
'poolfilltime':()=>import('./engines/poolfilltime.js'),
'pipeflow':()=>import('./engines/pipeflow.js'),
'sprinklerwateruse':()=>import('./engines/sprinklerwateruse.js'),
'insulationrvalue':()=>import('./engines/insulationrvalue.js'),
'curtainfabric':()=>import('./engines/curtainfabric.js'),
'evchargingtime':()=>import('./engines/evchargingtime.js'),
'evcostpermile':()=>import('./engines/evcostpermile.js'),
'fuelcostpermile':()=>import('./engines/fuelcostpermile.js'),
'annualmileage':()=>import('./engines/annualmileage.js'),
'vehicleownershipcost':()=>import('./engines/vehicleownershipcost.js'),
'fuelsavings':()=>import('./engines/fuelsavings.js'),
'attendancepercentage':()=>import('./engines/attendancepercentage.js'),
'typingspeed':()=>import('./engines/typingspeed.js'),
'recipescaling':()=>import('./engines/recipescaling.js'),
'bakingpanconversion':()=>import('./engines/bakingpanconversion.js'),
'photoprintsize':()=>import('./engines/photoprintsize.js'),
'overtimepay':()=>import('./engines/overtimepay.js?v=1481'),
'ptoaccrual':()=>import('./engines/ptoaccrual.js?v=1481'),
'salescommission':()=>import('./engines/salescommission.js?v=1481'),
'evchargingcost':()=>import('./engines/evchargingcost.js?v=1481'),
'cardepreciation':()=>import('./engines/cardepreciation.js?v=1481'),
'cdinterest':()=>import('./engines/cdinterest.js?v=1481'),
'dimensionalweight':()=>import('./engines/dimensionalweight.js?v=1481'),
'rentalyield':()=>import('./engines/rentalyield.js?v=1481'),
'carleasepayment':()=>import('./engines/carleasepayment.js?v=1481'),
'costperhire':()=>import('./engines/costperhire.js?v=1481'),
'dayssalesoutstanding':()=>import('./engines/dayssalesoutstanding.js'),
'bayestheorem':()=>import('./engines/bayestheorem.js'),
'molarconcentrationconvert':()=>import('./engines/molarconcentrationconvert.js'),
'rotationalkineticenergy':()=>import('./engines/rotationalkineticenergy.js'),
'sandvolume':()=>import('./engines/sandvolume.js'),
'interestcoverageratio':()=>import('./engines/interestcoverageratio.js'),
'poissonprobability':()=>import('./engines/poissonprobability.js'),
'momentofinertiaconvert':()=>import('./engines/momentofinertiaconvert.js'),
'newtongravitation':()=>import('./engines/newtongravitation.js'),
'plastervolume':()=>import('./engines/plastervolume.js'),
'cashconversioncycle':()=>import('./engines/cashconversioncycle.js'),
'binomialprobability':()=>import('./engines/binomialprobability.js'),
'massconcentrationconvert':()=>import('./engines/massconcentrationconvert.js'),
'coulomblaw':()=>import('./engines/coulomblaw.js'),
'rainwatercollection':()=>import('./engines/rainwatercollection.js'),
'payablesturnover':()=>import('./engines/payablesturnover.js'),
'geometricseq':()=>import('./engines/geometricseq.js'),
'pressureconvert':()=>import('./engines/pressureconvert.js'),
'capacitorcharge':()=>import('./engines/capacitorcharge.js'),
'pipevolume':()=>import('./engines/pipevolume.js'),
'interestcoverage':()=>import('./engines/interestcoverage.js'),
'operatingcashflowratio':()=>import('./engines/operatingcashflowratio.js'),
'meanabsdev':()=>import('./engines/meanabsdev.js'),
'angularaccelerationconvert':()=>import('./engines/angularaccelerationconvert.js'),
'rltimeconstant':()=>import('./engines/rltimeconstant.js'),
'deckcost':()=>import('./engines/deckcost.js'),
'earningsyield':()=>import('./engines/earningsyield.js'),
'medianabsdev':()=>import('./engines/medianabsdev.js'),
'heattransferconvert':()=>import('./engines/heattransferconvert.js'),
'projectilemotion':()=>import('./engines/projectilemotion.js'),
'landscapingcost':()=>import('./engines/landscapingcost.js'),
'savingsrate':()=>import('./engines/savingsrate.js'),
'linearinterpolation':()=>import('./engines/linearinterpolation.js'),
'volumetricheatconvert':()=>import('./engines/volumetricheatconvert.js'),
'gravitationalforce':()=>import('./engines/gravitationalforce.js'),
'excavationcost':()=>import('./engines/excavationcost.js'),'deckboard':()=>import('./engines/deckboard.js'),'freefall':()=>import('./engines/freefall.js'),'massflowconvert':()=>import('./engines/massflowconvert.js'),'vectorprojection':()=>import('./engines/vectorprojection.js'),'downpayment':()=>import('./engines/downpayment.js'),'flooringcost':()=>import('./engines/flooringcost.js'),'springperiod':()=>import('./engines/springperiod.js'),'specificheatconvert':()=>import('./engines/specificheatconvert.js'),'matrixadd':()=>import('./engines/matrixadd.js'),'debttoequity':()=>import('./engines/debttoequity.js'),'insulationcost':()=>import('./engines/insulationcost.js'),'rctimeconstant':()=>import('./engines/rctimeconstant.js'),'luminanceconvert':()=>import('./engines/luminanceconvert.js'),'iqr':()=>import('./engines/iqr.js'),'pegratio':()=>import('./engines/pegratio.js'),'pavingcost':()=>import('./engines/pavingcost.js'),'lcresonance':()=>import('./engines/lcresonance.js'),'illuminanceconvert':()=>import('./engines/illuminanceconvert.js'),'percentilerank':()=>import('./engines/percentilerank.js'),'debtratio':()=>import('./engines/debtratio.js'),'tilecost':()=>import('./engines/tilecost.js'),'inductivereactance':()=>import('./engines/inductivereactance.js'),'heatfluxconvert':()=>import('./engines/heatfluxconvert.js'),'coefficientvariation':()=>import('./engines/coefficientvariation.js'),'roic':()=>import('./engines/roic.js'),'drywallcost':()=>import('./engines/drywallcost.js'),'capacitivereactance':()=>import('./engines/capacitivereactance.js'),'conductivityconvert':()=>import('./engines/conductivityconvert.js'),'geometricmean':()=>import('./engines/geometricmean.js'),'pricetoearnings':()=>import('./engines/pricetoearnings.js'),'roofingcost':()=>import('./engines/roofingcost.js'),'snellslaw':()=>import('./engines/snellslaw.js'),'resistivityconvert':()=>import('./engines/resistivityconvert.js'),'vectoradd':()=>import('./engines/vectoradd.js'),'pricetobook':()=>import('./engines/pricetobook.js'),'sealant':()=>import('./engines/sealant.js'),'photonenergy':()=>import('./engines/photonenergy.js'),'surfacetensionconvert':()=>import('./engines/surfacetensionconvert.js'),'rootmeansquare':()=>import('./engines/rootmeansquare.js'),'bookvaluepershare':()=>import('./engines/bookvaluepershare.js'),'concretebag':()=>import('./engines/concretebag.js'),'orbitalvelocity':()=>import('./engines/orbitalvelocity.js'),'kinematicviscosityconvert':()=>import('./engines/kinematicviscosityconvert.js'),'harmonicmean':()=>import('./engines/harmonicmean.js'),'eps':()=>import('./engines/eps.js'),'paintcost':()=>import('./engines/paintcost.js'),'debroglie':()=>import('./engines/debroglie.js'),'electricfieldconvert':()=>import('./engines/electricfieldconvert.js'),'matrixtrace':()=>import('./engines/matrixtrace.js'),'dividendpayout':()=>import('./engines/dividendpayout.js'),'fencecost':()=>import('./engines/fencecost.js'),'escapevelocity':()=>import('./engines/escapevelocity.js'),'magneticdensityconvert':()=>import('./engines/magneticdensityconvert.js'),'matrixscalar':()=>import('./engines/matrixscalar.js'),'returnonequity':()=>import('./engines/returnonequity.js'),'lumbercost':()=>import('./engines/lumbercost.js'),'idealtransformer':()=>import('./engines/idealtransformer.js'),'magneticfluxconvert':()=>import('./engines/magneticfluxconvert.js'),'matrixtranspose':()=>import('./engines/matrixtranspose.js'),'returnonassets':()=>import('./engines/returnonassets.js'),'concretecost':()=>import('./engines/concretecost.js'),'pendulumperiod':()=>import('./engines/pendulumperiod.js'),'thermalconductivityconvert':()=>import('./engines/thermalconductivityconvert.js'),'matrixmultiply':()=>import('./engines/matrixmultiply.js'),'cashratio':()=>import('./engines/cashratio.js'),'wallpapercost':()=>import('./engines/wallpapercost.js'),'speedofsound':()=>import('./engines/speedofsound.js'),'conductanceconvert':()=>import('./engines/conductanceconvert.js'),'matrixinverse':()=>import('./engines/matrixinverse.js'),'loantovalue':()=>import('./engines/loantovalue.js'),'stair':()=>import('./engines/stair.js'),'frequencyperiod':()=>import('./engines/frequencyperiod.js'),'inductanceconvert':()=>import('./engines/inductanceconvert.js'),'matrixdeterminant':()=>import('./engines/matrixdeterminant.js'),'workingcapital':()=>import('./engines/workingcapital.js'),'printingcost':()=>import('./engines/printingcost.js'),'inductorenergy':()=>import('./engines/inductorenergy.js'),'capacitanceconvert':()=>import('./engines/capacitanceconvert.js'),'crossproduct':()=>import('./engines/crossproduct.js'),'fourohonek':()=>import('./engines/fourohonek.js'),'carpet':()=>import('./engines/carpet.js'),'resistorcombination':()=>import('./engines/resistorcombination.js'),'resistanceconvert':()=>import('./engines/resistanceconvert.js'),'dotproduct':()=>import('./engines/dotproduct.js'),'receivablesturnover':()=>import('./engines/receivablesturnover.js'),'sod':()=>import('./engines/sod.js'),'bowlingstrikerate':()=>import('./engines/bowlingstrikerate.js'),'capacitorcombination':()=>import('./engines/capacitorcombination.js'),'voltageconvert':()=>import('./engines/voltageconvert.js'),'rhombus':()=>import('./engines/rhombus.js'),'quickratio':()=>import('./engines/quickratio.js'),'bowlingaverage':()=>import('./engines/bowlingaverage.js'),'thermalexpansion':()=>import('./engines/thermalexpansion.js'),'currentconvert':()=>import('./engines/currentconvert.js'),'ellipsoid':()=>import('./engines/ellipsoid.js'),'assetturnover':()=>import('./engines/assetturnover.js'),'bowlingeconomy':()=>import('./engines/bowlingeconomy.js'),'reynolds':()=>import('./engines/reynolds.js'),'viscosityconvert':()=>import('./engines/viscosityconvert.js'),'annulus':()=>import('./engines/annulus.js'),'inventoryturnover':()=>import('./engines/inventoryturnover.js'),'battingstrikerate':()=>import('./engines/battingstrikerate.js'),'hydrostaticpressure':()=>import('./engines/hydrostaticpressure.js'),'powerconvert':()=>import('./engines/powerconvert.js'),'parallelogram':()=>import('./engines/parallelogram.js'),'straightlinedepreciation':()=>import('./engines/straightlinedepreciation.js'),'horizontaltank':()=>import('./engines/horizontaltank.js'),'centripetalacceleration':()=>import('./engines/centripetalacceleration.js'),'chargeconvert':()=>import('./engines/chargeconvert.js'),'regularpolygon':()=>import('./engines/regularpolygon.js'),'contributionmargin':()=>import('./engines/contributionmargin.js'),'poolvolume':()=>import('./engines/poolvolume.js'),'capacitorenergy':()=>import('./engines/capacitorenergy.js'),'angularvelocityconvert':()=>import('./engines/angularvelocityconvert.js'),'frustum':()=>import('./engines/frustum.js'),'markup':()=>import('./engines/markup.js'),'winpercentage':()=>import('./engines/winpercentage.js'),'springenergy':()=>import('./engines/springenergy.js'),'densityconvert':()=>import('./engines/densityconvert.js'),'paver':()=>import('./engines/paver.js'),'circlesector':()=>import('./engines/circlesector.js'),'billsplit':()=>import('./engines/billsplit.js'),'frictionforce':()=>import('./engines/frictionforce.js'),'accelerationconvert':()=>import('./engines/accelerationconvert.js'),'excavation':()=>import('./engines/excavation.js'),'annuitypayout':()=>import('./engines/annuitypayout.js'),'trainingvolume':()=>import('./engines/trainingvolume.js'),'distanceformula':()=>import('./engines/distanceformula.js'),'buoyancy':()=>import('./engines/buoyancy.js'),'meetingcost':()=>import('./engines/meetingcost.js'),'bondprice':()=>import('./engines/bondprice.js'),'standarderror':()=>import('./engines/standarderror.js'),'idealgas':()=>import('./engines/idealgas.js'),'torqueconvert':()=>import('./engines/torqueconvert.js'),'grout':()=>import('./engines/grout.js'),'networth':()=>import('./engines/networth.js'),'complexnumber':()=>import('./engines/complexnumber.js'),'centripetal':()=>import('./engines/centripetal.js'),'datarate':()=>import('./engines/datarate.js'),'topsoil':()=>import('./engines/topsoil.js'),'emergencyfund':()=>import('./engines/emergencyfund.js'),'sphericalcap':()=>import('./engines/sphericalcap.js'),'specificheat':()=>import('./engines/specificheat.js'),'flowrateconvert':()=>import('./engines/flowrateconvert.js'),'rebar':()=>import('./engines/rebar.js'),'presentvalue':()=>import('./engines/presentvalue.js'),'racepredict':()=>import('./engines/racepredict.js'),'hookeslaw':()=>import('./engines/hookeslaw.js'),'frequencyconvert':()=>import('./engines/frequencyconvert.js'),'wallpaper':()=>import('./engines/wallpaper.js'),'dividendyield':()=>import('./engines/dividendyield.js'),'cashoncash':()=>import('./engines/cashoncash.js'),'ellipsearea':()=>import('./engines/ellipsearea.js'),'torque':()=>import('./engines/torque.js'),'boardfoot':()=>import('./engines/boardfoot.js'),'waisthip':()=>import('./engines/waisthip.js'),'forceconvert':()=>import('./engines/forceconvert.js'),'battingaverage':()=>import('./engines/battingaverage.js'),'trapezoid':()=>import('./engines/trapezoid.js'),'work':()=>import('./engines/work.js'),'dscr':()=>import('./engines/dscr.js'),'flooring':()=>import('./engines/flooring.js'),'readingtime':()=>import('./engines/readingtime.js'),'cone':()=>import('./engines/cone.js'),'pressure':()=>import('./engines/pressure.js'),'currentratio':()=>import('./engines/currentratio.js'),'acceleration':()=>import('./engines/acceleration.js'),'mulch':()=>import('./engines/mulch.js'),'datastorage':()=>import('./engines/datastorage.js'),'workhours':()=>import('./engines/workhours.js'),'scientificnotation':()=>import('./engines/scientificnotation.js'),'bikegear':()=>import('./engines/bikegear.js'),'rectprism':()=>import('./engines/rectprism.js'),'screensize':()=>import('./engines/screensize.js'),'potentialenergy':()=>import('./engines/potentialenergy.js'),'fence':()=>import('./engines/fence.js'),'wavelength':()=>import('./engines/wavelength.js'),'asphalt':()=>import('./engines/asphalt.js'),'energyconvert':()=>import('./engines/energyconvert.js'),'businessdays':()=>import('./engines/businessdays.js'),'timeconvert':()=>import('./engines/timeconvert.js'),'momentum':()=>import('./engines/momentum.js'),'midpoint':()=>import('./engines/midpoint.js'),'steplength':()=>import('./engines/steplength.js'),'operatingmargin':()=>import('./engines/operatingmargin.js'),'angleconvert':()=>import('./engines/angleconvert.js'),'brick':()=>import('./engines/brick.js'),'zscore':()=>import('./engines/zscore.js'),'laptime':()=>import('./engines/laptime.js'),'currentyield':()=>import('./engines/currentyield.js'),'cadence':()=>import('./engines/cadence.js'),'power':()=>import('./engines/power.js'),'fueleconomy':()=>import('./engines/fueleconomy.js'),'drywall':()=>import('./engines/drywall.js'),'doubler':()=>import('./engines/doubler.js'),'waistheight':()=>import('./engines/waistheight.js'),'payraise':()=>import('./engines/payraise.js'),'roofpitch':()=>import('./engines/roofpitch.js'),'downloadtime':()=>import('./engines/downloadtime.js'),'arithmetic':()=>import('./engines/arithmetic.js'),'vat':()=>import('./engines/vat.js'),'force':()=>import('./engines/force.js'),'speedconvert':()=>import('./engines/speedconvert.js'),'gravel':()=>import('./engines/gravel.js'),'percenterror':()=>import('./engines/percenterror.js'),'datecalc':()=>import('./engines/datecalc.js'),'splits':()=>import('./engines/splits.js'),'kinetic':()=>import('./engines/kinetic.js'),'areaconvert':()=>import('./engines/areaconvert.js'),'loanamount':()=>import('./engines/loanamount.js'),'bsa':()=>import('./engines/bsa.js'),'paint':()=>import('./engines/paint.js'),'percentdiff':()=>import('./engines/percentdiff.js'),'electricity':()=>import('./engines/electricity.js'),'swim':()=>import('./engines/swim.js'),'ohm':()=>import('./engines/ohm.js'),'volume-converter':()=>import('./engines/volume-converter.js'),'tile':()=>import('./engines/tile.js'),'pace':()=>import('./engines/pace.js'),'density':()=>import('./engines/density.js'),'temperature':()=>import('./engines/temperature.js'),'weight-converter':()=>import('./engines/weight-converter.js'),'loan-comparison':()=>import('./engines/loan-comparison.js'),'bmr':()=>import('./engines/bmr.js'),'length-converter':()=>import('./engines/length-converter.js'),'concrete-volume':()=>import('./engines/concrete-volume.js'),'bmi':()=>import('./engines/bmi.js'),'debt-to-income':()=>import('./engines/debt-to-income.js'),'sphere':()=>import('./engines/sphere.js'),'cylinder-volume':()=>import('./engines/cylinder-volume.js'),'triangle':()=>import('./engines/triangle.js'),'circle':()=>import('./engines/circle.js'),'exponent':()=>import('./engines/exponent.js'),'logarithm':()=>import('./engines/logarithm.js'),'permutation-combination':()=>import('./engines/permutation-combination.js'),'prime-factorization':()=>import('./engines/prime-factorization.js'),'quadratic':()=>import('./engines/quadratic.js'),'gcf-lcm':()=>import('./engines/gcf-lcm.js?v=451'),'fraction':()=>import('./engines/fraction.js'),'standard-deviation':()=>import('./engines/standard-deviation.js'),'weighted-average':()=>import('./engines/weighted-average.js'),'average':()=>import('./engines/average.js'),'percentage-change':()=>import('./engines/percentage-change.js'),'unit-price':()=>import('./engines/unit-price.js'),'salary':()=>import('./engines/salary.js'),'tip':()=>import('./engines/tip.js'),'discount':()=>import('./engines/discount.js'),'irr':()=>import('./engines/irr.js'),'npv':()=>import('./engines/npv.js'),'payback-period':()=>import('./engines/payback-period.js'),'apy':()=>import('./engines/apy.js'),'inflation':()=>import('./engines/inflation.js'),'simple-interest':()=>import('./engines/simple-interest.js'),'sales-tax':()=>import('./engines/sales-tax.js'),'profit-margin':()=>import('./engines/profit-margin.js'),'break-even':()=>import('./engines/break-even.js'),'roi':()=>import('./engines/roi.js'),'cagr':()=>import('./engines/cagr.js'),'rent-vs-buy':()=>import('./engines/rent-vs-buy.js'),'credit-card-payoff':()=>import('./engines/credit-card-payoff.js'),'savings-goal':()=>import('./engines/savings-goal.js'),'loan-payoff':()=>import('./engines/loan-payoff.js'),'auto-loan':()=>import('./engines/auto-loan.js'),'retirement-growth':()=>import('./engines/retirement-growth.js'),'sip-growth':()=>import('./engines/sip-growth.js'),mortgage:()=>import('./engines/mortgage.js'),loan:()=>import('./engines/loan.js?v=152'),compound:()=>import('./engines/compound.js?v=152'),pythagorean:()=>import('./engines/pythagorean.js'),perimeter:()=>import('./engines/perimeter.js'),area:()=>import('./engines/area.js'),'date-difference':()=>import('./engines/date-difference.js'),age:()=>import('./engines/age.js'),ratio:()=>import('./engines/ratio.js'),percentage:()=>import('./engines/percentage.js'),time:()=>import('./engines/time.js'),'speed-distance-time':()=>import('./engines/speed-distance-time.js'),grade:()=>import('./engines/grade.js'),slope:()=>import('./engines/slope.js'),volume:()=>import('./engines/volume.js')};
const root=document.getElementById('calculator-tool');
if(root){
 const form=document.getElementById('calculator-inputs'),value=document.getElementById('calc-result'),rows=document.getElementById('calc-breakdown'),error=document.getElementById('calc-error'),status=document.getElementById('calc-status');
 const repeaters=[...form.querySelectorAll('[data-repeatable]')];let refresh=()=>{};let serial=0;
 function rowCount(group){return group.querySelector('[data-rows]').children.length;}
 function updateButtons(group){const count=rowCount(group),max=Number(group.dataset.max)||20;group.querySelector('[data-add-row]').disabled=count>=max;for(const b of group.querySelectorAll('[data-remove-row]'))b.disabled=count<=1;group.querySelector('[data-row-count]').textContent=`${count} of ${max} rows`;}
 function addRow(group,initial={}){
  const container=group.querySelector('[data-rows]');if(container.children.length>=(Number(group.dataset.max)||20))return;
  const row=document.createElement('div');row.className='calc-repeat-row';row.dataset.repeatRow='';const key=serial++;
  for(const col of JSON.parse(group.dataset.columns)){
   const wrap=document.createElement('div');wrap.className='calc-repeat-field';const label=document.createElement('label'),input=document.createElement('input');
   input.id=`${group.dataset.name}-${key}-${col.name}`;input.name=`${group.dataset.name}[${key}][${col.name}]`;input.type='number';input.step='any';input.inputMode='decimal';input.dataset.column=col.name;input.required=true;input.value=initial[col.name]??'';
   if(col.min!==undefined)input.min=col.min;if(col.max!==undefined)input.max=col.max;
   label.htmlFor=input.id;label.textContent=col.label;wrap.append(label,input);row.append(wrap);
  }
  const remove=document.createElement('button');remove.type='button';remove.className='subtle-button';remove.dataset.removeRow='';remove.textContent='Remove';remove.setAttribute('aria-label','Remove coursework row');row.append(remove);container.append(row);updateButtons(group);return row;
 }
 function resetGroup(group){group.querySelector('[data-rows]').replaceChildren();for(const seed of JSON.parse(group.dataset.defaults))addRow(group,seed);updateButtons(group);}
 for(const group of repeaters){resetGroup(group);group.querySelector('[data-add-row]').addEventListener('click',()=>{const row=addRow(group);refresh();row?.querySelector('input')?.focus();});group.addEventListener('click',event=>{const button=event.target.closest('[data-remove-row]');if(button&&rowCount(group)>1){button.closest('[data-repeat-row]').remove();updateButtons(group);refresh();}});}
 form.noValidate=true;form.addEventListener('submit',event=>{event.preventDefault();refresh();const invalid=form.querySelector('[aria-invalid="true"]');if(invalid)invalid.focus();else document.querySelector('.result-panel')?.scrollIntoView({block:'nearest',behavior:matchMedia('(prefers-reduced-motion: reduce)').matches?'auto':'smooth'});});
 const reset=form.querySelector('[type=reset]');const calculate=document.createElement('button');calculate.type='submit';calculate.className='subtle-button';calculate.textContent='Calculate';if(reset)reset.before(calculate);else form.append(calculate);
 // Date defaults come from the visitor's local calendar, never UTC today.
 const now=new Date(),localToday=`${String(now.getFullYear()).padStart(4,'0')}-${String(now.getMonth()+1).padStart(2,'0')}-${String(now.getDate()).padStart(2,'0')}`;
 for(const field of form.querySelectorAll('input[data-default-today]')){field.value=localToday;field.defaultValue=localToday;}
 if(root.dataset.engine==='date-difference'){
  const start=form.elements.namedItem('start_date'),end=form.elements.namedItem('end_date');
  const shortcuts=document.createElement('div');shortcuts.className='date-shortcuts';shortcuts.setAttribute('role','group');shortcuts.setAttribute('aria-label','Date shortcuts');
  const notice=document.createElement('span');notice.className='date-action-status';notice.setAttribute('role','status');
  const localDate=()=>{const d=new Date();return `${String(d.getFullYear()).padStart(4,'0')}-${String(d.getMonth()+1).padStart(2,'0')}-${String(d.getDate()).padStart(2,'0')}`;};
  const actions=[['Start: Today','Set start date to today',()=>{start.value=localDate();return 'Start date set to today.';}],['End: Today','Set end date to today',()=>{end.value=localDate();return 'End date set to today.';}],['Swap dates','Swap start and end dates',()=>{const old=start.value;start.value=end.value;end.value=old;return 'Start and end dates swapped.';}]];
  for(const [text,label,act] of actions){const button=document.createElement('button');button.type='button';button.className='subtle-button';button.textContent=text;button.setAttribute('aria-label',label);button.addEventListener('click',()=>{notice.textContent=act();refresh();});shortcuts.append(button);}
  shortcuts.append(notice);const hint=form.querySelector(':scope > .field-note');if(hint)hint.before(shortcuts);else form.append(shortcuts);
  form.addEventListener('reset',()=>{notice.textContent='';});
 }
 const load=loaders[root.dataset.engine];
 if(!load)status.textContent='Calculator unavailable.';
 else load().then(engine=>{
  function update(){
   for(const group of form.querySelectorAll('[data-when-name]')){const control=form.elements.namedItem(group.dataset.whenName);const second=group.dataset.secondName?form.elements.namedItem(group.dataset.secondName):null;const visible=control&&group.dataset.whenValues.split(',').includes(control.value)&&(!group.dataset.secondName||(second&&group.dataset.secondValues.split(',').includes(second.value)));group.hidden=!visible;for(const field of group.querySelectorAll('input,select'))field.disabled=!visible;}
   if(root.dataset.engine==='ratio'){const missing=form.elements.namedItem('mode')?.value==='missing';const unknown=form.elements.namedItem('unknown')?.value;for(const name of ['a','b','d','e']){const field=form.elements.namedItem(name);if(field){const group=field.closest('.calculator-field');if(!group.hidden){field.disabled=missing&&name===unknown;field.placeholder=field.disabled?'Calculated automatically':'';field.setAttribute('aria-label',field.disabled?'Missing value — calculated automatically':(group.querySelector('label')?.textContent||name));}}}}
   if(root.dataset.engine==='age'&&!form.elements.namedItem('birth_date')?.value){value.textContent='—';rows.replaceChildren();status.textContent='Enter your date of birth to calculate your age.';error.hidden=true;error.textContent='';return;}
   try{
    for(const field of form.querySelectorAll('input'))field.removeAttribute('aria-invalid');
    const inputs={};
    for(const field of form.querySelectorAll('input[name],select[name]')){
     if(field.disabled||field.closest('[data-repeatable]'))continue;
     if(field.tagName==='SELECT')inputs[field.name]=field.value;
     else if(field.type==='date'){if(!field.value||!field.validity.valid){field.setAttribute('aria-invalid','true');throw Error('Enter a complete valid '+(form.querySelector('label[for="'+field.id+'"]')?.textContent.trim()||'date')+'.');}inputs[field.name]=field.value;}
     else{if(field.value.trim()===''){if(!field.required)continue;field.setAttribute('aria-invalid','true');throw Error('Enter '+(form.querySelector('label[for="'+field.id+'"]')?.textContent.trim()||field.name)+'.');}if(!field.validity.valid){field.setAttribute('aria-invalid','true');throw Error(field.validationMessage||'Check this input.');}inputs[field.name]=Number(field.value);}
    }
    for(const group of repeaters){inputs[group.dataset.name]=[...group.querySelector('[data-rows]').children].map(row=>{const item={};for(const field of row.querySelectorAll('input[data-column]')){if(field.value.trim()==='')throw Error('Complete each coursework score and weight, or remove the unused row.');item[field.dataset.column]=Number(field.value);}return item;});}
    const result=engine.calculate(inputs);value.textContent=result.value;rows.replaceChildren();
    for(const [label,text] of result.rows){const p=document.createElement('p'),span=document.createElement('span'),strong=document.createElement('strong');span.textContent=label;strong.textContent=text;p.append(span,strong);rows.append(p);}
    error.hidden=true;error.textContent='';status.textContent='';
   }catch(e){value.textContent='—';rows.replaceChildren();status.textContent='Check your inputs.';error.textContent=e.message;error.hidden=false;}
  }
  refresh=update;let timer;form.addEventListener('input',()=>{clearTimeout(timer);timer=setTimeout(update,180);});form.addEventListener('change',()=>{clearTimeout(timer);update();});form.addEventListener('reset',()=>setTimeout(()=>{for(const group of repeaters)resetGroup(group);update();},0));update();
 }).catch(()=>{status.textContent='This calculator could not load. Refresh the page to try again.';});
}
