from sys import argv


def getprostaterisk(familyHistory, ancestryValue, haplotype, repeatValue):
    """This function will ask a variety of questions about the person's medical history. The output is their risk for prostate cancer"""
    history = familyHistory
    if history == "No":
        numprostate = '110/' + str(110+343)
        print ("This person does not have a family history of prostate cancer. Their risk is %s " %(numprostate))
    else:
        ancestry = ancestryValue
        ancestry = int(ancestry)
        if ancestry>=20.4:
            haplotype = haplotype
            if haplotype == 'AA':
                numprostate = '3/' + str(3+10)
                print ("This person has a family history of prostate cancer, is %s percent European, and has Haplotype %s. Their risk is %s " %(ancestry, haplotype, numprostate))
            else:
                numprostate = '14/' + str(14+7)
                print ("This person has a family history of prostate cancer, is %s percent European, and has Haplotype %s. Their risk is %s " %(ancestry, haplotype, numprostate))
        else:
            repeat = repeatValue
            repeat = int(repeat)
            if repeat >=16:
                numprostate = '19/' + str(19+38)
                print ("This person has a family history of prostate cancer, is %s percent European, and has %s AR_GGC repeats. Their risk is %s " %(ancestry, repeat, numprostate))
            else:
                numprostate = '7/' + str(7+4)
                print ("This person has a family history of prostate cancer, is %s percent European, and has %s AR_GGC repeats. Their risk is %s " %(ancestry, repeat, numprostate))
                
getprostaterisk(argv[1],argv[2],argv[3],argv[4])
