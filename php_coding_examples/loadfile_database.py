# -*- coding: utf-8 -*-
"""
Spyder Editor
@Author - Brennan McFarland
"""

import ensembl_download
import sqlite3
import sys

def generateDatabase(species, gene, directory):
    connection = sqlite3.connect(directory + "proteinSequenceDB.db");
    
    cursor = connection.cursor();
    
    connection.execute("DROP TABLE IF EXISTS GeneOrthologs");
    
    connection.execute("""CREATE TABLE IF NOT EXISTS GeneOrthologs ( 
    timestamp integer primary key,
    sourceAnimal text, 
    sourceSequence text, 
    targetAnimal text, 
    targetSequence text, 
    similaritySource2Target text,
    similarityTarget2Source text
    );""");
    connection.commit();
    
    proteinSequences = ensembl_download.getsequences(species,gene)
    
    #need for loop to go into each dict, and check the target species name.
    #Example: target=proteinSequences[2]['target']['species']
    
    for row in proteinSequences:
        connection.execute("INSERT INTO GeneOrthologs(sourceAnimal,sourceSequence, targetAnimal, targetSequence, similaritySource2Target, similarityTarget2Source) VALUES (?,?,?,?,?,?)", (row['source']['species'], row['source']['align_seq'], row['target']['species'], row['target']['align_seq'], row['target']['perc_id'], row['source']['perc_id']));
    
    connection.commit()
    

#generateDatabase(sys.argv[1], sys.argv[2], sys.argv[3])
    
generateDatabase('homo_sapiens','TENM1','/tmp/bmes550.project')