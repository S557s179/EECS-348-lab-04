CC = gcc



myProgram: main.o isOdd.o
	gcc -Wall -g -o myProgram main.o isOdd.o
	
main.o: main.c isOdd.h
	gcc -Wall -g -c main.c

isOdd.o: isOdd.h isOdd.c
	gcc -Wall -g -c isOdd.c 
hello:
	echo "Hello EECS 348"

clean:
	rm -f main.o isEven.o myProgram